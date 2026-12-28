<?php

namespace App\Repositories;

use App\Interfaces\Repositories\BranchRepositoryInterface;
use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class BranchRepository implements BranchRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?Branch
    {
        return Branch::query()
            ->with(['headOffice', 'region'])
            ->find($id);
    }

    public function findByUuid(string $uuid): ?Branch
    {
        return Branch::query()
            ->with(['headOffice', 'region'])
            ->where('uuid', $uuid)
            ->first();
    }

    public function create(array $attributes): Branch
    {
        return Branch::query()->create($attributes);
    }

    public function update(Branch $branch, array $attributes): Branch
    {
        $branch->update($attributes);

        return $branch->refresh();
    }

    public function delete(Branch $branch): bool
    {
        return (bool) $branch->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search, 'is_active' => true])
            ->orderBy('code')
            ->get()
            ->map(fn (Branch $branch) => [
                'value' => $branch->uuid,
                'label' => "{$branch->code} - {$branch->name}",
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
        return Branch::query()
            ->with(['headOffice', 'region'])
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['head_office_id'] ?? null, function (Builder $query, string $headOfficeId): void {
                $query->where('head_office_id', $headOfficeId);
            })
            ->when($filters['region_id'] ?? null, function (Builder $query, string $regionId): void {
                $query->where('region_id', $regionId);
            })
            ->when(array_key_exists('is_active', $filters), function (Builder $query) use ($filters): void {
                $query->where('is_active', (bool) $filters['is_active']);
            });
    }
}
