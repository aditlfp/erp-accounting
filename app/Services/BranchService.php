<?php

namespace App\Services;

use App\Interfaces\Repositories\BranchRepositoryInterface;
use App\Models\Branch;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BranchService
{
    public function __construct(
        private readonly BranchRepositoryInterface $branchRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->branchRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?Branch
    {
        return $this->branchRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->branchRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->branchRepository->findActive($filters);
    }

    public function create(array $attributes): Branch
    {
        return $this->branchRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): Branch
    {
        $branch = $this->findOrFail($uuid);

        return $this->branchRepository->update($branch, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $branch = $this->findOrFail($uuid);

        return $this->branchRepository->delete($branch);
    }

    private function findOrFail(string $uuid): Branch
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Branch not found.');
    }
}
