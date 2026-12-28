<?php

namespace App\Repositories;

use App\Interfaces\Repositories\CustomerRepositoryInterface;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?Customer
    {
        return Customer::query()->find($id);
    }

    public function findByUuid(string $uuid): ?Customer
    {
        return Customer::query()->where('uuid', $uuid)->first();
    }

    public function create(array $attributes): Customer
    {
        return Customer::query()->create($attributes);
    }

    public function update(Customer $customer, array $attributes): Customer
    {
        $customer->update($attributes);

        return $customer->refresh();
    }

    public function delete(Customer $customer): bool
    {
        return (bool) $customer->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search, 'is_active' => true])
            ->orderBy('code')
            ->get()
            ->map(fn (Customer $customer) => [
                'value' => $customer->uuid,
                'label' => "{$customer->code} - {$customer->name}",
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
        return Customer::query()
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
