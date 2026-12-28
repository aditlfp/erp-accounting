<?php

namespace App\Services;

use App\Interfaces\Repositories\TypeAccountRepositoryInterface;
use App\Models\TypeAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TypeAccountService
{
    public function __construct(
        private readonly TypeAccountRepositoryInterface $typeAccountRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->typeAccountRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?TypeAccount
    {
        return $this->typeAccountRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->typeAccountRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->typeAccountRepository->findActive($filters);
    }

    public function create(array $attributes): TypeAccount
    {
        return $this->typeAccountRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): TypeAccount
    {
        $typeAccount = $this->findOrFail($uuid);

        return $this->typeAccountRepository->update($typeAccount, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $typeAccount = $this->findOrFail($uuid);

        return $this->typeAccountRepository->delete($typeAccount);
    }

    private function findOrFail(string $uuid): TypeAccount
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Type account not found.');
    }
}
