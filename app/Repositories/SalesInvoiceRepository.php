<?php

namespace App\Repositories;

use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use App\Models\SalesInvoice;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SalesInvoiceRepository implements SalesInvoiceRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?SalesInvoice
    {
        return SalesInvoice::query()
            ->with($this->defaultWith())
            ->find($id);
    }

    public function findByUuid(string $uuid): ?SalesInvoice
    {
        return SalesInvoice::query()
            ->with($this->defaultWith())
            ->where('uuid', $uuid)
            ->first();
    }

    public function findByInvoiceNo(string $invoiceNo): ?SalesInvoice
    {
        return SalesInvoice::query()
            ->with($this->defaultWith())
            ->where('invoice_no', $invoiceNo)
            ->first();
    }

    public function create(array $attributes): SalesInvoice
    {
        return SalesInvoice::query()->create($attributes);
    }

    public function update(SalesInvoice $salesInvoice, array $attributes): SalesInvoice
    {
        $salesInvoice->update($attributes);

        return $salesInvoice->refresh()->load($this->defaultWith());
    }

    public function delete(SalesInvoice $salesInvoice): bool
    {
        return (bool) $salesInvoice->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query([
            'search' => $search,
            'status_paid' => 'unpaid',
        ])
            ->orderByDesc('tanggal')
            ->get()
            ->map(fn (SalesInvoice $invoice) => [
                'value' => $invoice->uuid,
                'label' => "{$invoice->invoice_no} - {$invoice->customer?->name}",
            ]);
    }

    public function findUnpaid(array $filters = []): Collection
    {
        return $this->query([
            ...$filters,
            'status_paid' => $filters['status_paid'] ?? 'unpaid_or_partial',
        ])
            ->orderBy('jatuh_tempo')
            ->get();
    }

    public function getOutstandingSummary(array $filters = []): array
    {
        $invoices = $this->findUnpaid($filters);

        return [
            'invoice_count' => $invoices->count(),
            'total_amount' => round((float) $invoices->sum('total'), 2),
            'paid_amount' => round((float) $invoices->sum('paid_amount'), 2),
            'remaining_amount' => round((float) $invoices->sum('remaining_amount'), 2),
        ];
    }

    public function getAgingData(array $filters = []): array
    {
        $today = Carbon::today();
        $buckets = [
            'current' => 0.0,
            '1_30' => 0.0,
            '31_60' => 0.0,
            '61_90' => 0.0,
            '90_plus' => 0.0,
        ];

        $this->findUnpaid($filters)->each(function (SalesInvoice $invoice) use ($today, &$buckets): void {
            $daysPastDue = $invoice->jatuh_tempo->diffInDays($today, false);
            $amount = (float) $invoice->remaining_amount;

            if ($daysPastDue <= 0) {
                $buckets['current'] += $amount;
                return;
            }

            if ($daysPastDue <= 30) {
                $buckets['1_30'] += $amount;
                return;
            }

            if ($daysPastDue <= 60) {
                $buckets['31_60'] += $amount;
                return;
            }

            if ($daysPastDue <= 90) {
                $buckets['61_90'] += $amount;
                return;
            }

            $buckets['90_plus'] += $amount;
        });

        return array_map(
            fn (float $amount): float => round($amount, 2),
            $buckets,
        );
    }

    public function invoiceNoExists(string $invoiceNo, ?string $exceptUuid = null): bool
    {
        return SalesInvoice::query()
            ->where('invoice_no', $invoiceNo)
            ->when($exceptUuid, fn (Builder $query) => $query->where('uuid', '!=', $exceptUuid))
            ->exists();
    }

    private function query(array $filters = []): Builder
    {
        return SalesInvoice::query()
            ->with($this->defaultWith())
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('invoice_no', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('customer', function (Builder $customerQuery) use ($search): void {
                            $customerQuery->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('branch', function (Builder $branchQuery) use ($search): void {
                            $branchQuery->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['customer_id'] ?? null, function (Builder $query, string $customerId): void {
                $query->where('customer_id', $customerId);
            })
            ->when($filters['cabang_id'] ?? null, function (Builder $query, string $branchId): void {
                $query->where('cabang_id', $branchId);
            })
            ->when($filters['created_by'] ?? null, function (Builder $query, string $createdBy): void {
                $query->where('created_by', $createdBy);
            })
            ->when($filters['status_paid'] ?? null, function (Builder $query, string $status): void {
                if ($status === 'unpaid_or_partial') {
                    $query->whereIn('status_paid', ['unpaid', 'partial']);

                    return;
                }

                $query->where('status_paid', $status);
            })
            ->when($filters['tanggal_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('tanggal', '>=', $dateFrom);
            })
            ->when($filters['tanggal_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('tanggal', '<=', $dateTo);
            })
            ->when($filters['jatuh_tempo_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('jatuh_tempo', '>=', $dateFrom);
            })
            ->when($filters['jatuh_tempo_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('jatuh_tempo', '<=', $dateTo);
            });
    }

    private function defaultWith(): array
    {
        return [
            'customer',
            'branch',
            'user',
            'receivablePayments',
        ];
    }
}
