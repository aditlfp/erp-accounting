<?php

namespace App\Interfaces\Repositories;

use App\Models\TypeAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface TypeAccountRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?TypeAccount;

    public function findByUuid(string $uuid): ?TypeAccount;

    public function create(array $attributes): TypeAccount;

    public function update(TypeAccount $typeAccount, array $attributes): TypeAccount;

    public function delete(TypeAccount $typeAccount): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
