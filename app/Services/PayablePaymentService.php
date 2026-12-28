<?php

namespace App\Services;

use App\Interfaces\Repositories\PayablePaymentRepositoryInterface;
use App\Interfaces\Repositories\PurchaseInvoiceRepositoryInterface;
use App\Models\PayablePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PayablePaymentService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly PayablePaymentRepositoryInterface $payablePaymentRepository,
        private readonly PayableService $payableService,
        private readonly PurchaseInvoiceRepositoryInterface $purchaseInvoiceRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->payablePaymentRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?PayablePayment
    {
        return $this->payablePaymentRepository->findByUuid($uuid);
    }

    public function getPaymentSummary(array $filters = []): array
    {
        return $this->payablePaymentRepository->getPaymentSummary($filters);
    }

    public function getByPurchaseInvoiceUuid(string $purchaseInvoiceUuid): Collection
    {
        return $this->payablePaymentRepository->getByPurchaseInvoiceUuid($purchaseInvoiceUuid);
    }

    public function create(array $attributes): PayablePayment
    {
        $purchaseInvoice = $this->purchaseInvoiceRepository->findByUuid($attributes['purchase_invoice_id'])
            ?? throw new \InvalidArgumentException('Purchase invoice not found.');

        $paymentAmount = round((float) $attributes['nominal'], 2);
        $remainingAmount = (float) $purchaseInvoice->remaining_amount;

        if ($paymentAmount > $remainingAmount) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal pembayaran tidak boleh melebihi sisa invoice.',
            ]);
        }

        return DB::transaction(function () use ($attributes, $paymentAmount, $purchaseInvoice): PayablePayment {
            $payment = $this->payablePaymentRepository->create([
                'uuid' => (string) Str::uuid(),
                'purchase_invoice_id' => $attributes['purchase_invoice_id'],
                'tanggal' => $attributes['tanggal'],
                'nominal' => $paymentAmount,
                'metode_pembayaran' => $attributes['metode_pembayaran'],
                'reference_no' => $attributes['reference_no'] ?? null,
                'keterangan' => $attributes['keterangan'] ?? null,
                'created_by' => $attributes['created_by'],
            ]);

            $updatedInvoice = $this->payableService->updatePayableSummary($purchaseInvoice->uuid);

            $this->payableService->postPayableJournal([
                'type' => 'payable_payment',
                'tanggal' => $payment->tanggal->format('Y-m-d'),
                'cabang_id' => $updatedInvoice->cabang_id,
                'nominal' => (float) $payment->nominal,
                'reference_no' => $updatedInvoice->invoice_no,
                'keterangan' => $payment->keterangan,
                'created_by' => $payment->created_by,
            ]);

            $this->activityLogService->logModelEvent('payable_payment.created', $payment, [
                'invoice_no' => $updatedInvoice->invoice_no,
                'nominal' => (float) $payment->nominal,
                'status_paid' => $updatedInvoice->status_paid,
            ]);

            return $payment->refresh()->load(['purchaseInvoice.supplier', 'purchaseInvoice.branch', 'user']);
        });
    }
}
