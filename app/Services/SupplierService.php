<?php

namespace App\Services;

use App\Interfaces\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SupplierService
{
    public function __construct(
        private readonly SupplierRepositoryInterface $supplierRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->supplierRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?Supplier
    {
        return $this->supplierRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->supplierRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->supplierRepository->findActive($filters);
    }

    public function create(array $attributes): Supplier
    {
        return $this->supplierRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): Supplier
    {
        $supplier = $this->findOrFail($uuid);

        return $this->supplierRepository->update($supplier, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $supplier = $this->findOrFail($uuid);

        return $this->supplierRepository->delete($supplier);
    }

    private function findOrFail(string $uuid): Supplier
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Supplier not found.');
    }
}
