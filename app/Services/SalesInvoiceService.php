<?php

namespace App\Services;

use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use App\Models\SalesInvoice;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SalesInvoiceService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly ReceivableService $receivableService,
        private readonly SalesInvoiceRepositoryInterface $salesInvoiceRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->salesInvoiceRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?SalesInvoice
    {
        return $this->salesInvoiceRepository->findByUuid($uuid);
    }

    public function findUnpaid(array $filters = []): Collection
    {
        return $this->salesInvoiceRepository->findUnpaid($filters);
    }

    public function getOutstandingSummary(array $filters = []): array
    {
        return $this->salesInvoiceRepository->getOutstandingSummary($filters);
    }

    public function parseInvoiceContent(?string $storedContent): array
    {
        if (! filled($storedContent)) {
            return [
                'note' => null,
                'item_rows' => [],
            ];
        }

        $decoded = json_decode($storedContent, true);

        if (! is_array($decoded) || ! array_key_exists('items', $decoded)) {
            return [
                'note' => $storedContent,
                'item_rows' => [],
            ];
        }

        return [
            'note' => filled($decoded['note'] ?? null) ? trim((string) $decoded['note']) : null,
            'item_rows' => $this->normalizeItemRows($decoded['items'] ?? []),
        ];
    }

    public function calculateInvoiceTotal(array $itemRows): float
    {
        return round(
            collect($this->normalizeItemRows($itemRows))
                ->sum(fn (array $row): float => (float) $row['amount']),
            2,
        );
    }

    public function create(array $attributes): SalesInvoice
    {
        $invoiceNo = $attributes['invoice_no'] ?? $this->generateInvoiceNumber($attributes['tanggal']);
        $itemRows = $this->normalizeItemRows($attributes['item_rows'] ?? []);
        $total = $this->calculateInvoiceTotal($itemRows);

        if ($total <= 0) {
            throw ValidationException::withMessages([
                'item_rows' => 'Sales invoice harus memiliki minimal satu baris item dengan nominal lebih besar dari nol.',
            ]);
        }

        if ($this->salesInvoiceRepository->invoiceNoExists($invoiceNo)) {
            throw ValidationException::withMessages([
                'invoice_no' => 'Nomor invoice sudah digunakan.',
            ]);
        }

        return DB::transaction(function () use ($attributes, $invoiceNo): SalesInvoice {
            $salesInvoice = $this->salesInvoiceRepository->create([
                'uuid' => (string) Str::uuid(),
                'invoice_no' => $invoiceNo,
                'customer_id' => $attributes['customer_id'],
                'cabang_id' => $attributes['cabang_id'],
                'tanggal' => $attributes['tanggal'],
                'jatuh_tempo' => $attributes['jatuh_tempo'],
                'total' => $total,
                'paid_amount' => 0,
                'remaining_amount' => $total,
                'status_paid' => 'unpaid',
                'keterangan' => $this->buildInvoiceContent(
                    $itemRows,
                    $attributes['invoice_note'] ?? null,
                ),
                'created_by' => $attributes['created_by'],
            ]);

            $this->receivableService->postReceivableJournal([
                'type' => 'sales_invoice',
                'tanggal' => $salesInvoice->tanggal->format('Y-m-d'),
                'cabang_id' => $salesInvoice->cabang_id,
                'nominal' => $total,
                'reference_no' => $salesInvoice->invoice_no,
                'keterangan' => 'Posting invoice penjualan '.$salesInvoice->invoice_no,
                'created_by' => $salesInvoice->created_by,
            ]);

            $salesInvoice = $this->receivableService->updateReceivableSummary($salesInvoice->uuid);

            $this->activityLogService->logModelEvent('sales_invoice.created', $salesInvoice, [
                'invoice_no' => $salesInvoice->invoice_no,
                'total' => (float) $salesInvoice->total,
            ]);

            return $salesInvoice;
        });
    }

    public function update(string $uuid, array $attributes): SalesInvoice
    {
        $salesInvoice = $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Sales invoice not found.');

        $invoiceNo = $attributes['invoice_no'] ?? $salesInvoice->invoice_no;
        $itemRows = $this->normalizeItemRows($attributes['item_rows'] ?? []);
        $newTotal = $this->calculateInvoiceTotal($itemRows);
        $paidAmount = round((float) $salesInvoice->paid_amount, 2);

        if ($newTotal <= 0) {
            throw ValidationException::withMessages([
                'item_rows' => 'Sales invoice harus memiliki minimal satu baris item dengan nominal lebih besar dari nol.',
            ]);
        }

        if ($newTotal < $paidAmount) {
            throw ValidationException::withMessages([
                'total' => 'Total invoice tidak boleh lebih kecil dari total pembayaran yang sudah diterima.',
            ]);
        }

        if ($this->salesInvoiceRepository->invoiceNoExists($invoiceNo, $salesInvoice->uuid)) {
            throw ValidationException::withMessages([
                'invoice_no' => 'Nomor invoice sudah digunakan.',
            ]);
        }

        if (($attributes['cabang_id'] ?? $salesInvoice->cabang_id) !== $salesInvoice->cabang_id) {
            throw ValidationException::withMessages([
                'cabang_id' => 'Branch invoice tidak dapat diubah setelah invoice diposting.',
            ]);
        }

        if (($attributes['tanggal'] ?? $salesInvoice->tanggal->format('Y-m-d')) !== $salesInvoice->tanggal->format('Y-m-d')) {
            throw ValidationException::withMessages([
                'tanggal' => 'Tanggal invoice tidak dapat diubah setelah invoice diposting.',
            ]);
        }

        return DB::transaction(function () use ($attributes, $salesInvoice, $invoiceNo, $itemRows, $newTotal): SalesInvoice {
            $previousTotal = round((float) $salesInvoice->total, 2);
            $delta = round($newTotal - $previousTotal, 2);

            $salesInvoice = $this->salesInvoiceRepository->update($salesInvoice, [
                'invoice_no' => $invoiceNo,
                'customer_id' => $attributes['customer_id'],
                'cabang_id' => $attributes['cabang_id'],
                'tanggal' => $attributes['tanggal'],
                'jatuh_tempo' => $attributes['jatuh_tempo'],
                'total' => $newTotal,
                'keterangan' => $this->buildInvoiceContent(
                    $itemRows,
                    $attributes['invoice_note'] ?? null,
                ),
            ]);

            $salesInvoice = $this->receivableService->updateReceivableSummary($salesInvoice->uuid);

            if (abs($delta) >= 0.01) {
                $this->receivableService->postReceivableJournal([
                    'type' => 'sales_invoice_adjustment',
                    'direction' => $delta > 0 ? 'increase' : 'decrease',
                    'tanggal' => $salesInvoice->tanggal->format('Y-m-d'),
                    'cabang_id' => $salesInvoice->cabang_id,
                    'nominal' => abs($delta),
                    'reference_no' => $salesInvoice->invoice_no,
                    'keterangan' => 'Adjustment invoice penjualan '.$salesInvoice->invoice_no,
                    'created_by' => $attributes['updated_by'] ?? $salesInvoice->created_by,
                ]);
            }

            $this->activityLogService->logModelEvent('sales_invoice.updated', $salesInvoice, [
                'invoice_no' => $salesInvoice->invoice_no,
                'total' => (float) $salesInvoice->total,
                'previous_total' => $previousTotal,
            ]);

            return $salesInvoice;
        });
    }

    public function generateInvoiceNumber(?string $date = null): string
    {
        $invoiceDate = $date ? Carbon::parse($date) : now();
        $prefix = 'INV-'.$invoiceDate->format('Ymd').'-';
        $sequence = 1;

        do {
            $invoiceNo = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while ($this->salesInvoiceRepository->invoiceNoExists($invoiceNo));

        return $invoiceNo;
    }

    private function buildInvoiceContent(array $itemRows, ?string $note = null): ?string
    {
        $payload = [
            'note' => filled($note) ? trim((string) $note) : null,
            'items' => $this->normalizeItemRows($itemRows),
        ];

        if (blank($payload['note']) && count($payload['items']) === 0) {
            return null;
        }

        return json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function normalizeItemRows(array $itemRows): array
    {
        return collect($itemRows)
            ->map(fn ($row) => is_array($row) ? $row : [])
            ->map(function (array $row): array {
                return [
                    'item_name' => trim((string) Arr::get($row, 'item_name', '')),
                    'description' => trim((string) Arr::get($row, 'description', '')),
                    'amount' => round((float) Arr::get($row, 'amount', 0), 2),
                ];
            })
            ->filter(function (array $row): bool {
                return filled($row['item_name'])
                    || filled($row['description'])
                    || $row['amount'] > 0;
            })
            ->values()
            ->all();
    }
}
