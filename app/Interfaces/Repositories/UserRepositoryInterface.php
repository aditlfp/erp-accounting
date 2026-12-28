<?php

namespace App\Interfaces\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    public function findByUuid(string $uuid): ?User;

    public function findByUsername(string $username): ?User;

    public function create(array $attributes): User;

    public function update(User $user, array $attributes): User;

    public function delete(User $user): bool;

    public function usernameExists(string $username, ?string $exceptUuid = null): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
