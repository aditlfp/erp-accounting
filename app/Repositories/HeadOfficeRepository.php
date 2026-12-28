<?php

namespace App\Repositories;

use App\Interfaces\Repositories\HeadOfficeRepositoryInterface;
use App\Models\HeadOffice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class HeadOfficeRepository implements HeadOfficeRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?HeadOffice
    {
        return HeadOffice::query()->find($id);
    }

    public function findByUuid(string $uuid): ?HeadOffice
    {
        return HeadOffice::query()->where('uuid', $uuid)->first();
    }

    public function create(array $attributes): HeadOffice
    {
        return HeadOffice::query()->create($attributes);
    }

    public function update(HeadOffice $headOffice, array $attributes): HeadOffice
    {
        $headOffice->update($attributes);

        return $headOffice->refresh();
    }

    public function delete(HeadOffice $headOffice): bool
    {
        return (bool) $headOffice->delete();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query(['search' => $search, 'is_active' => true])
            ->orderBy('code')
            ->get()
            ->map(fn (HeadOffice $headOffice) => [
                'value' => $headOffice->uuid,
                'label' => "{$headOffice->code} - {$headOffice->name}",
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
        return HeadOffice::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists('is_active', $filters), function (Builder $query) use ($filters): void {
                $query->where('is_active', (bool) $filters['is_active']);
            });
    }
}
