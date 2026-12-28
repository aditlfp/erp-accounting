<?php

namespace App\Repositories;

use App\Interfaces\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SupplierRepository implements SupplierRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?Supplier
    {
        return Supplier::query()->find($id);
    }

    public function findByUuid(string $uuid): ?Supplier
    {
        return Supplier::query()->where('uuid', $uuid)->first();
    }

    public function create(array $attributes): Supplier
    {
        return Supplier::query()->create($attributes);
    }

    public function update(Supplier $supplier, array $attributes): Supplier
    {
        $supplier->update($attributes);

        return $supplier->refresh();
    }

    public function delete(Supplier $supplier): bool
    {
        return (bool) $supplier->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search, 'is_active' => true])
            ->orderBy('code')
            ->get()
            ->map(fn (Supplier $supplier) => [
                'value' => $supplier->uuid,
                'label' => "{$supplier->code} - {$supplier->name}",
            ]);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->query([...$filters, 'is_active' => true])
            ->orderBy('code')
            ->get();
    }

    private function query(array $filters = []): Builder
    {
        return Supplier::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists('is_active', $filters), function (Builder $query) use ($filters): void {
                $query->where('is_active', (bool) $filters['is_active']);
            });
    }
}
