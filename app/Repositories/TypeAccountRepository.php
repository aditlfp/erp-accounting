<?php

namespace App\Repositories;

use App\Interfaces\Repositories\TypeAccountRepositoryInterface;
use App\Models\TypeAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TypeAccountRepository implements TypeAccountRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?TypeAccount
    {
        return TypeAccount::query()->find($id);
    }

    public function findByUuid(string $uuid): ?TypeAccount
    {
        return TypeAccount::query()->where('uuid', $uuid)->first();
    }

    public function create(array $attributes): TypeAccount
    {
        return TypeAccount::query()->create($attributes);
    }

    public function update(TypeAccount $typeAccount, array $attributes): TypeAccount
    {
        $typeAccount->update($attributes);

        return $typeAccount->refresh();
    }

    public function delete(TypeAccount $typeAccount): bool
    {
        return (bool) $typeAccount->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search])
            ->where('is_active', true)
            ->orderBy('code')
            ->get()
            ->map(fn (TypeAccount $typeAccount) => [
                'value' => $typeAccount->uuid,
                'label' => "{$typeAccount->code} - {$typeAccount->name}",
            ]);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->query([...$filters, 'is_active' => true])
            ->orderBy('code')
            ->get();
    }

    private function query(array $filters = []): Builder
    {
        return TypeAccount::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists('is_active', $filters), function (Builder $query) use ($filters): void {
                $query->where('is_active', (bool) $filters['is_active']);
            });
    }
}
