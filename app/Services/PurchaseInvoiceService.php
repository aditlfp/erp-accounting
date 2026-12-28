<?php

namespace App\Services;

use App\Interfaces\Repositories\PurchaseInvoiceRepositoryInterface;
use App\Models\PurchaseInvoice;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseInvoiceService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly PayableService $payableService,
        private readonly PurchaseInvoiceRepositoryInterface $purchaseInvoiceRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->purchaseInvoiceRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?PurchaseInvoice
    {
        return $this->purchaseInvoiceRepository->findByUuid($uuid);
    }

    public function findUnpaid(array $filters = []): Collection
    {
        return $this->purchaseInvoiceRepository->findUnpaid($filters);
    }

    public function getOutstandingSummary(array $filters = []): array
    {
        return $this->purchaseInvoiceRepository->getOutstandingSummary($filters);
    }

    public function create(array $attributes): PurchaseInvoice
    {
        $invoiceNo = $attributes['invoice_no'] ?? $this->generateInvoiceNumber($attributes['tanggal']);
        $total = round((float) ($attributes['total'] ?? 0), 2);

        if ($total <= 0) {
            throw ValidationException::withMessages([
                'total' => 'Total invoice pembelian harus lebih besar dari nol.',
            ]);
        }

        if ($this->purchaseInvoiceRepository->invoiceNoExists($invoiceNo)) {
            throw ValidationException::withMessages([
                'invoice_no' => 'Nomor invoice sudah digunakan.',
            ]);
        }

        return DB::transaction(function () use ($attributes, $invoiceNo, $total): PurchaseInvoice {
            $purchaseInvoice = $this->purchaseInvoiceRepository->create([
                'uuid' => (string) Str::uuid(),
                'invoice_no' => $invoiceNo,
                'supplier_id' => $attributes['supplier_id'],
                'cabang_id' => $attributes['cabang_id'],
                'tanggal' => $attributes['tanggal'],
                'jatuh_tempo' => $attributes['jatuh_tempo'],
                'total' => $total,
                'paid_amount' => 0,
                'remaining_amount' => $total,
                'status_paid' => 'unpaid',
                'keterangan' => $attributes['keterangan'] ?? null,
                'created_by' => $attributes['created_by'],
            ]);

            $this->payableService->postPayableJournal([
                'type' => 'purchase_invoice',
                'tanggal' => $purchaseInvoice->tanggal->format('Y-m-d'),
                'cabang_id' => $purchaseInvoice->cabang_id,
                'nominal' => $total,
                'reference_no' => $purchaseInvoice->invoice_no,
                'keterangan' => $purchaseInvoice->keterangan,
                'created_by' => $purchaseInvoice->created_by,
            ]);

            $purchaseInvoice = $this->payableService->updatePayableSummary($purchaseInvoice->uuid);

            $this->activityLogService->logModelEvent('purchase_invoice.created', $purchaseInvoice, [
                'invoice_no' => $purchaseInvoice->invoice_no,
                'total' => (float) $purchaseInvoice->total,
            ]);

            return $purchaseInvoice;
        });
    }

    public function update(string $uuid, array $attributes): PurchaseInvoice
    {
        $purchaseInvoice = $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Purchase invoice not found.');

        $invoiceNo = $attributes['invoice_no'] ?? $purchaseInvoice->invoice_no;
        $newTotal = round((float) ($attributes['total'] ?? 0), 2);
        $paidAmount = round((float) $purchaseInvoice->paid_amount, 2);

        if ($newTotal <= 0) {
            throw ValidationException::withMessages([
                'total' => 'Total invoice pembelian harus lebih besar dari nol.',
            ]);
        }

        if ($newTotal < $paidAmount) {
            throw ValidationException::withMessages([
                'total' => 'Total invoice tidak boleh lebih kecil dari total pembayaran yang sudah dilakukan.',
            ]);
        }

        if ($this->purchaseInvoiceRepository->invoiceNoExists($invoiceNo, $purchaseInvoice->uuid)) {
            throw ValidationException::withMessages([
                'invoice_no' => 'Nomor invoice sudah digunakan.',
            ]);
        }

        if (($attributes['cabang_id'] ?? $purchaseInvoice->cabang_id) !== $purchaseInvoice->cabang_id) {
            throw ValidationException::withMessages([
                'cabang_id' => 'Branch invoice tidak dapat diubah setelah invoice diposting.',
            ]);
        }

        if (($attributes['tanggal'] ?? $purchaseInvoice->tanggal->format('Y-m-d')) !== $purchaseInvoice->tanggal->format('Y-m-d')) {
            throw ValidationException::withMessages([
                'tanggal' => 'Tanggal invoice tidak dapat diubah setelah invoice diposting.',
            ]);
        }

        return DB::transaction(function () use ($attributes, $purchaseInvoice, $invoiceNo, $newTotal): PurchaseInvoice {
            $previousTotal = round((float) $purchaseInvoice->total, 2);
            $delta = round($newTotal - $previousTotal, 2);

            $purchaseInvoice = $this->purchaseInvoiceRepository->update($purchaseInvoice, [
                'invoice_no' => $invoiceNo,
                'supplier_id' => $attributes['supplier_id'],
                'cabang_id' => $attributes['cabang_id'],
                'tanggal' => $attributes['tanggal'],
                'jatuh_tempo' => $attributes['jatuh_tempo'],
                'total' => $newTotal,
                'keterangan' => $attributes['keterangan'] ?? null,
            ]);

            $purchaseInvoice = $this->payableService->updatePayableSummary($purchaseInvoice->uuid);

            if (abs($delta) >= 0.01) {
                $this->payableService->postPayableJournal([
                    'type' => 'purchase_invoice_adjustment',
                    'direction' => $delta > 0 ? 'increase' : 'decrease',
                    'tanggal' => $purchaseInvoice->tanggal->format('Y-m-d'),
                    'cabang_id' => $purchaseInvoice->cabang_id,
                    'nominal' => abs($delta),
                    'reference_no' => $purchaseInvoice->invoice_no,
                    'keterangan' => 'Adjustment invoice pembelian '.$purchaseInvoice->invoice_no,
                    'created_by' => $attributes['updated_by'] ?? $purchaseInvoice->created_by,
                ]);
            }

            $this->activityLogService->logModelEvent('purchase_invoice.updated', $purchaseInvoice, [
                'invoice_no' => $purchaseInvoice->invoice_no,
                'total' => (float) $purchaseInvoice->total,
                'previous_total' => $previousTotal,
            ]);

            return $purchaseInvoice;
        });
    }

    public function generateInvoiceNumber(?string $date = null): string
    {
        $invoiceDate = $date ? Carbon::parse($date) : now();
        $prefix = 'PINV-'.$invoiceDate->format('Ymd').'-';
        $sequence = 1;

        do {
            $invoiceNo = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while ($this->purchaseInvoiceRepository->invoiceNoExists($invoiceNo));

        return $invoiceNo;
    }
}
