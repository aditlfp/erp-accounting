<?php

namespace App\Interfaces\Repositories;

use App\Models\ChartAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ChartAccountRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?ChartAccount;

    public function findByUuid(string $uuid): ?ChartAccount;

    public function findByKdAccount(string $kdAccount): ?ChartAccount;

    public function create(array $attributes): ChartAccount;

    public function update(ChartAccount $chartAccount, array $attributes): ChartAccount;

    public function delete(ChartAccount $chartAccount): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;

    public function kdAccountExists(string $kdAccount, ?string $exceptUuid = null): bool;

    public function isUsedInJournalEntries(string $chartAccountUuid): bool;
}
