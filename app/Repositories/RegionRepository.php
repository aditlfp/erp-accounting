<?php

namespace App\Repositories;

use App\Interfaces\Repositories\RegionRepositoryInterface;
use App\Models\Region;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RegionRepository implements RegionRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?Region
    {
        return Region::query()->find($id);
    }

    public function findByUuid(string $uuid): ?Region
    {
        return Region::query()->where('uuid', $uuid)->first();
    }

    public function create(array $attributes): Region
    {
        return Region::query()->create($attributes);
    }

    public function update(Region $region, array $attributes): Region
    {
        $region->update($attributes);

        return $region->refresh();
    }

    public function delete(Region $region): bool
    {
        return (bool) $region->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search, 'is_active' => true])
            ->orderBy('code')
            ->get()
            ->map(fn (Region $region) => [
                'value' => $region->uuid,
                'label' => "{$region->code} - {$region->name}",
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
        return Region::query()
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
