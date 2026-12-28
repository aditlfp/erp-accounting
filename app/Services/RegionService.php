<?php

namespace App\Services;

use App\Interfaces\Repositories\RegionRepositoryInterface;
use App\Models\Region;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class RegionService
{
    public function __construct(
        private readonly RegionRepositoryInterface $regionRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->regionRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?Region
    {
        return $this->regionRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->regionRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->regionRepository->findActive($filters);
    }

    public function create(array $attributes): Region
    {
        return $this->regionRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): Region
    {
        $region = $this->findOrFail($uuid);

        return $this->regionRepository->update($region, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $region = $this->findOrFail($uuid);

        return $this->regionRepository->delete($region);
    }

    private function findOrFail(string $uuid): Region
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Region not found.');
    }
}
