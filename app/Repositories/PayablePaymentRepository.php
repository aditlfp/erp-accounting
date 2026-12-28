<?php

namespace App\Repositories;

use App\Interfaces\Repositories\PayablePaymentRepositoryInterface;
use App\Models\PayablePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PayablePaymentRepository implements PayablePaymentRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?PayablePayment
    {
        return PayablePayment::query()
            ->with($this->defaultWith())
            ->find($id);
    }

    public function findByUuid(string $uuid): ?PayablePayment
    {
        return PayablePayment::query()
            ->with($this->defaultWith())
            ->where('uuid', $uuid)
            ->first();
    }

    public function create(array $attributes): PayablePayment
    {
        return PayablePayment::query()->create($attributes);
    }

    public function update(PayablePayment $payablePayment, array $attributes): PayablePayment
    {
        $payablePayment->update($attributes);

        return $payablePayment->refresh()->load($this->defaultWith());
    }

    public function delete(PayablePayment $payablePayment): bool
    {
        return (bool) $payablePayment->delete();
    }

    public function getByPurchaseInvoiceUuid(string $purchaseInvoiceUuid): Collection
    {
        return $this->query(['purchase_invoice_id' => $purchaseInvoiceUuid])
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
        return PayablePayment::query()
            ->with($this->defaultWith())
            ->when($filters['purchase_invoice_id'] ?? null, function (Builder $query, string $invoiceUuid): void {
                $query->where('purchase_invoice_id', $invoiceUuid);
            })
            ->when($filters['supplier_id'] ?? null, function (Builder $query, string $supplierId): void {
                $query->whereHas('purchaseInvoice', function (Builder $invoiceQuery) use ($supplierId): void {
                    $invoiceQuery->where('supplier_id', $supplierId);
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
                        ->orWhereHas('purchaseInvoice', function (Builder $invoiceQuery) use ($search): void {
                            $invoiceQuery->where('invoice_no', 'like', "%{$search}%");
                        });
                });
            });
    }

    private function defaultWith(): array
    {
        return [
            'purchaseInvoice.supplier',
            'purchaseInvoice.branch',
            'user',
        ];
    }
}
