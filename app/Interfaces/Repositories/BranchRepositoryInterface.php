<?php

namespace App\Interfaces\Repositories;

use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BranchRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Branch;

    public function findByUuid(string $uuid): ?Branch;

    public function create(array $attributes): Branch;

    public function update(Branch $branch, array $attributes): Branch;

    public function delete(Branch $branch): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
