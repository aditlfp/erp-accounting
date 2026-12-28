<?php

namespace App\Interfaces\Repositories;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface SupplierRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Supplier;

    public function findByUuid(string $uuid): ?Supplier;

    public function create(array $attributes): Supplier;

    public function update(Supplier $supplier, array $attributes): Supplier;

    public function delete(Supplier $supplier): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
