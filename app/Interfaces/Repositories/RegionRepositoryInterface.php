<?php

namespace App\Interfaces\Repositories;

use App\Models\Region;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface RegionRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Region;

    public function findByUuid(string $uuid): ?Region;

    public function create(array $attributes): Region;

    public function update(Region $region, array $attributes): Region;

    public function delete(Region $region): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
