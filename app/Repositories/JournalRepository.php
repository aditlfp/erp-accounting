<?php

namespace App\Repositories;

use App\Interfaces\Repositories\JournalRepositoryInterface;
use App\Models\Journal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class JournalRepository implements JournalRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?Journal
    {
        return Journal::query()
            ->with($this->defaultWith())
            ->find($id);
    }

    public function findByUuid(string $uuid): ?Journal
    {
        return Journal::query()
            ->with($this->defaultWith())
            ->where('uuid', $uuid)
            ->first();
    }

    public function findByNoTrans(string $noTrans): ?Journal
    {
        return Journal::query()
            ->with($this->defaultWith())
            ->where('no_trans', $noTrans)
            ->first();
    }

    public function create(array $attributes): Journal
    {
        return Journal::query()->create($attributes);
    }

    public function update(Journal $journal, array $attributes): Journal
    {
        $journal->update($attributes);

        return $journal->refresh()->load($this->defaultWith());
    }

    public function delete(Journal $journal): bool
    {
        return (bool) $journal->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search])
            ->orderByDesc('tanggal')
            ->orderByDesc('no_trans')
            ->get()
            ->map(fn (Journal $journal) => [
                'value' => $journal->uuid,
                'label' => "{$journal->no_trans} - {$journal->jenis_transaksi}",
            ]);
    }

    public function findByBranch(string $branchUuid): Collection
    {
        return $this->query(['cabang_id' => $branchUuid])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();
    }

    public function getJournalList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->getAllPaginated($filters, $perPage);
    }

    public function getJournalDetail(string $uuid): ?Journal
    {
        return $this->findByUuid($uuid);
    }

    public function noTransExists(string $noTrans, ?string $exceptUuid = null): bool
    {
        return Journal::query()
            ->where('no_trans', $noTrans)
            ->when($exceptUuid, fn (Builder $query) => $query->where('uuid', '!=', $exceptUuid))
            ->exists();
    }

    private function query(array $filters = []): Builder
    {
        return Journal::query()
            ->with($this->defaultWith())
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('no_trans', 'like', "%{$search}%")
                        ->orWhere('jenis_transaksi', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('branch', function (Builder $branchQuery) use ($search): void {
                            $branchQuery->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['cabang_id'] ?? null, function (Builder $query, string $branchUuid): void {
                $query->where('cabang_id', $branchUuid);
            })
            ->when($filters['created_by'] ?? null, function (Builder $query, string $createdBy): void {
                $query->where('created_by', $createdBy);
            })
            ->when($filters['jenis_transaksi'] ?? null, function (Builder $query, string $jenisTransaksi): void {
                $query->where('jenis_transaksi', $jenisTransaksi);
            })
            ->when($filters['tanggal_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('tanggal', '>=', $dateFrom);
            })
            ->when($filters['tanggal_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('tanggal', '<=', $dateTo);
            });
    }

    private function defaultWith(): array
    {
        return [
            'branch',
            'user',
            'details.chartAccount',
        ];
    }
}
