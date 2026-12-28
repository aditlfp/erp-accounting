<?php

namespace App\Interfaces\Repositories;

use App\Models\Journal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface JournalRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Journal;

    public function findByUuid(string $uuid): ?Journal;

    public function findByNoTrans(string $noTrans): ?Journal;

    public function create(array $attributes): Journal;

    public function update(Journal $journal, array $attributes): Journal;

    public function delete(Journal $journal): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findByBranch(string $branchUuid): Collection;

    public function getJournalList(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function getJournalDetail(string $uuid): ?Journal;

    public function noTransExists(string $noTrans, ?string $exceptUuid = null): bool;
}
