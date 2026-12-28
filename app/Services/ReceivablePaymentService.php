<?php

namespace App\Services;

use App\Interfaces\Repositories\ReceivablePaymentRepositoryInterface;
use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use App\Models\ReceivablePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReceivablePaymentService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly ReceivablePaymentRepositoryInterface $receivablePaymentRepository,
        private readonly ReceivableService $receivableService,
        private readonly SalesInvoiceRepositoryInterface $salesInvoiceRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->receivablePaymentRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?ReceivablePayment
    {
        return $this->receivablePaymentRepository->findByUuid($uuid);
    }

    public function getPaymentSummary(array $filters = []): array
    {
        return $this->receivablePaymentRepository->getPaymentSummary($filters);
    }

    public function getBySalesInvoiceUuid(string $salesInvoiceUuid): Collection
    {
        return $this->receivablePaymentRepository->getBySalesInvoiceUuid($salesInvoiceUuid);
    }

    public function create(array $attributes): ReceivablePayment
    {
        $salesInvoice = $this->salesInvoiceRepository->findByUuid($attributes['sales_invoice_id'])
            ?? throw new \InvalidArgumentException('Sales invoice not found.');

        $paymentAmount = round((float) $attributes['nominal'], 2);
        $remainingAmount = (float) $salesInvoice->remaining_amount;

        if ($paymentAmount > $remainingAmount) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal pembayaran tidak boleh melebihi sisa invoice.',
            ]);
        }

        return DB::transaction(function () use ($attributes, $paymentAmount, $salesInvoice): ReceivablePayment {
            $payment = $this->receivablePaymentRepository->create([
                'uuid' => (string) Str::uuid(),
                'sales_invoice_id' => $attributes['sales_invoice_id'],
                'tanggal' => $attributes['tanggal'],
                'nominal' => $paymentAmount,
                'metode_pembayaran' => $attributes['metode_pembayaran'],
                'reference_no' => $attributes['reference_no'] ?? null,
                'keterangan' => $attributes['keterangan'] ?? null,
                'created_by' => $attributes['created_by'],
            ]);

            $updatedInvoice = $this->receivableService->updateReceivableSummary($salesInvoice->uuid);

            $this->receivableService->postReceivableJournal([
                'type' => 'receivable_payment',
                'tanggal' => $payment->tanggal->format('Y-m-d'),
                'cabang_id' => $updatedInvoice->cabang_id,
                'nominal' => (float) $payment->nominal,
                'reference_no' => $updatedInvoice->invoice_no,
                'keterangan' => $payment->keterangan,
                'created_by' => $payment->created_by,
            ]);

            $this->activityLogService->logModelEvent('receivable_payment.created', $payment, [
                'invoice_no' => $updatedInvoice->invoice_no,
                'nominal' => (float) $payment->nominal,
                'status_paid' => $updatedInvoice->status_paid,
            ]);

            return $payment->refresh()->load(['salesInvoice.customer', 'salesInvoice.branch', 'user']);
        });
    }
}
