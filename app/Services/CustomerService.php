<?php

namespace App\Services;

use App\Interfaces\Repositories\CustomerRepositoryInterface;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->customerRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?Customer
    {
        return $this->customerRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->customerRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->customerRepository->findActive($filters);
    }

    public function create(array $attributes): Customer
    {
        return $this->customerRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): Customer
    {
        $customer = $this->findOrFail($uuid);

        return $this->customerRepository->update($customer, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $customer = $this->findOrFail($uuid);

        return $this->customerRepository->delete($customer);
    }

    private function findOrFail(string $uuid): Customer
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Customer not found.');
    }
}
