<?php

namespace App\Services;

use App\Interfaces\Repositories\HeadOfficeRepositoryInterface;
use App\Models\HeadOffice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class HeadOfficeService
{
    public function __construct(
        private readonly HeadOfficeRepositoryInterface $headOfficeRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->headOfficeRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?HeadOffice
    {
        return $this->headOfficeRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->headOfficeRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->headOfficeRepository->findActive($filters);
    }

    public function create(array $attributes): HeadOffice
    {
        return $this->headOfficeRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): HeadOffice
    {
        $headOffice = $this->findOrFail($uuid);

        return $this->headOfficeRepository->update($headOffice, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $headOffice = $this->findOrFail($uuid);

        return $this->headOfficeRepository->delete($headOffice);
    }

    private function findOrFail(string $uuid): HeadOffice
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Head office not found.');
    }
}
