<?php

namespace App\Repositories;

use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Models\JournalDetail;
use App\Models\ChartAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ChartAccountRepository implements ChartAccountRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('kd_account')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?ChartAccount
    {
        return ChartAccount::query()
            ->with('typeAccount')
            ->find($id);
    }

    public function findByUuid(string $uuid): ?ChartAccount
    {
        return ChartAccount::query()
            ->with('typeAccount')
            ->where('uuid', $uuid)
            ->first();
    }

    public function findByKdAccount(string $kdAccount): ?ChartAccount
    {
        return ChartAccount::query()->where('kd_account', $kdAccount)->first();
    }

    public function create(array $attributes): ChartAccount
    {
        return ChartAccount::query()->create($attributes);
    }

    public function update(ChartAccount $chartAccount, array $attributes): ChartAccount
    {
        $chartAccount->update($attributes);

        return $chartAccount->refresh();
    }

    public function delete(ChartAccount $chartAccount): bool
    {
        return (bool) $chartAccount->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search, 'is_active' => true])
            ->orderBy('kd_account')
            ->get()
            ->map(fn (ChartAccount $chartAccount) => [
                'value' => $chartAccount->uuid,
                'label' => "{$chartAccount->kd_account} - {$chartAccount->nm_account}",
            ]);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->query([...$filters, 'is_active' => true])
            ->orderBy('kd_account')
            ->get();
    }

    public function kdAccountExists(string $kdAccount, ?string $exceptUuid = null): bool
    {
        return ChartAccount::query()
            ->where('kd_account', $kdAccount)
            ->when($exceptUuid, fn ($query) => $query->where('uuid', '!=', $exceptUuid))
            ->exists();
    }

    public function isUsedInJournalEntries(string $chartAccountUuid): bool
    {
        return JournalDetail::query()
            ->where('chart_account_id', $chartAccountUuid)
            ->exists();
    }

    private function query(array $filters = []): Builder
    {
        return ChartAccount::query()
            ->with('typeAccount')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('kd_account', 'like', "%{$search}%")
                        ->orWhere('nm_account', 'like', "%{$search}%");
                });
            })
            ->when($filters['type_account_id'] ?? null, function (Builder $query, string $typeAccountId): void {
                $query->where('type_account_id', $typeAccountId);
            })
            ->when(array_key_exists('is_active', $filters), function (Builder $query) use ($filters): void {
                $query->where('is_active', (bool) $filters['is_active']);
            });
    }
}
