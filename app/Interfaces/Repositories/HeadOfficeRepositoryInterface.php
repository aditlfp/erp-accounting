<?php

namespace App\Interfaces\Repositories;

use App\Models\HeadOffice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface HeadOfficeRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?HeadOffice;

    public function findByUuid(string $uuid): ?HeadOffice;

    public function create(array $attributes): HeadOffice;

    public function update(HeadOffice $headOffice, array $attributes): HeadOffice;

    public function delete(HeadOffice $headOffice): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
