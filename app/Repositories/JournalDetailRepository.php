<?php

namespace App\Repositories;

use App\Interfaces\Repositories\JournalDetailRepositoryInterface;
use App\Models\JournalDetail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class JournalDetailRepository implements JournalDetailRepositoryInterface
{
    public function getAll(array $filters = []): Collection
    {
        return $this->query($filters)
            ->orderBy('journal_id')
            ->orderByDesc('created_at')
            ->get();
    }

    public function findById(int $id): ?JournalDetail
    {
        return JournalDetail::query()
            ->with($this->defaultWith())
            ->find($id);
    }

    public function findByUuid(string $uuid): ?JournalDetail
    {
        return JournalDetail::query()
            ->with($this->defaultWith())
            ->where('uuid', $uuid)
            ->first();
    }

    public function create(array $attributes): JournalDetail
    {
        return JournalDetail::query()->create($attributes);
    }

    public function update(JournalDetail $journalDetail, array $attributes): JournalDetail
    {
        $journalDetail->update($attributes);

        return $journalDetail->refresh()->load($this->defaultWith());
    }

    public function delete(JournalDetail $journalDetail): bool
    {
        return (bool) $journalDetail->delete();
    }

    public function createMany(array $attributes): Collection
    {
        return collect($attributes)->map(function (array $item): JournalDetail {
            return JournalDetail::query()->create($item);
        });
    }

    public function deleteByJournalUuid(string $journalUuid): int
    {
        return JournalDetail::query()->where('journal_id', $journalUuid)->delete();
    }

    public function getByJournalUuid(string $journalUuid): Collection
    {
        return $this->query(['journal_id' => $journalUuid])
            ->orderBy('posisi')
            ->orderByDesc('nominal')
            ->get();
    }

    public function getJournalDetail(string $uuid): ?JournalDetail
    {
        return $this->findByUuid($uuid);
    }

    public function existsForChartAccount(string $chartAccountUuid): bool
    {
        return JournalDetail::query()
            ->where('chart_account_id', $chartAccountUuid)
            ->exists();
    }

    private function query(array $filters = []): Builder
    {
        return JournalDetail::query()
            ->with($this->defaultWith())
            ->when($filters['journal_id'] ?? null, function (Builder $query, string $journalUuid): void {
                $query->where('journal_id', $journalUuid);
            })
            ->when($filters['chart_account_id'] ?? null, function (Builder $query, string $chartAccountUuid): void {
                $query->where('chart_account_id', $chartAccountUuid);
            })
            ->when($filters['posisi'] ?? null, function (Builder $query, string $position): void {
                $query->where('posisi', $position);
            });
    }

    private function defaultWith(): array
    {
        return [
            'journal.branch',
            'journal.user',
            'chartAccount.typeAccount',
        ];
    }
}
