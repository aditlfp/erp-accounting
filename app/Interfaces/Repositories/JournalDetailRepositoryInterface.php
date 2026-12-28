<?php

namespace App\Interfaces\Repositories;

use App\Models\JournalDetail;
use Illuminate\Support\Collection;

interface JournalDetailRepositoryInterface
{
    public function getAll(array $filters = []): Collection;

    public function findById(int $id): ?JournalDetail;

    public function findByUuid(string $uuid): ?JournalDetail;

    public function create(array $attributes): JournalDetail;

    public function update(JournalDetail $journalDetail, array $attributes): JournalDetail;

    public function delete(JournalDetail $journalDetail): bool;

    public function createMany(array $attributes): Collection;

    public function deleteByJournalUuid(string $journalUuid): int;

    public function getByJournalUuid(string $journalUuid): Collection;

    public function getJournalDetail(string $uuid): ?JournalDetail;

    public function existsForChartAccount(string $chartAccountUuid): bool;
}
