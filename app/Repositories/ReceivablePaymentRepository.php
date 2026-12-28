<?php

namespace App\Repositories;

use App\Interfaces\Repositories\ReceivablePaymentRepositoryInterface;
use App\Models\ReceivablePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReceivablePaymentRepository implements ReceivablePaymentRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?ReceivablePayment
    {
        return ReceivablePayment::query()
            ->with($this->defaultWith())
            ->find($id);
    }

    public function findByUuid(string $uuid): ?ReceivablePayment
    {
        return ReceivablePayment::query()
            ->with($this->defaultWith())
            ->where('uuid', $uuid)
            ->first();
    }

    public function create(array $attributes): ReceivablePayment
    {
        return ReceivablePayment::query()->create($attributes);
    }

    public function update(ReceivablePayment $receivablePayment, array $attributes): ReceivablePayment
    {
        $receivablePayment->update($attributes);

        return $receivablePayment->refresh()->load($this->defaultWith());
    }

    public function delete(ReceivablePayment $receivablePayment): bool
    {
        return (bool) $receivablePayment->delete();
    }

    public function getBySalesInvoiceUuid(string $salesInvoiceUuid): Collection
    {
        return $this->query(['sales_invoice_id' => $salesInvoiceUuid])
            ->orderByDesc('tanggal')
            ->get();
    }

    public function getPaymentSummary(array $filters = []): array
    {
        $payments = $this->query($filters)->get();

        return [
            'payment_count' => $payments->count(),
            'total_nominal' => round((float) $payments->sum('nominal'), 2),
        ];
    }

    private function query(array $filters = []): Builder
    {
        return ReceivablePayment::query()
            ->with($this->defaultWith())
            ->when($filters['sales_invoice_id'] ?? null, function (Builder $query, string $invoiceUuid): void {
                $query->where('sales_invoice_id', $invoiceUuid);
            })
            ->when($filters['customer_id'] ?? null, function (Builder $query, string $customerId): void {
                $query->whereHas('salesInvoice', function (Builder $invoiceQuery) use ($customerId): void {
                    $invoiceQuery->where('customer_id', $customerId);
                });
            })
            ->when($filters['created_by'] ?? null, function (Builder $query, string $createdBy): void {
                $query->where('created_by', $createdBy);
            })
            ->when($filters['metode_pembayaran'] ?? null, function (Builder $query, string $paymentMethod): void {
                $query->where('metode_pembayaran', $paymentMethod);
            })
            ->when($filters['tanggal_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('tanggal', '>=', $dateFrom);
            })
            ->when($filters['tanggal_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('tanggal', '<=', $dateTo);
            })
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('reference_no', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhere('metode_pembayaran', 'like', "%{$search}%")
                        ->orWhereHas('salesInvoice', function (Builder $invoiceQuery) use ($search): void {
                            $invoiceQuery->where('invoice_no', 'like', "%{$search}%");
                        });
                });
            });
    }

    private function defaultWith(): array
    {
        return [
            'salesInvoice.customer',
            'salesInvoice.branch',
            'user',
        ];
    }
}
