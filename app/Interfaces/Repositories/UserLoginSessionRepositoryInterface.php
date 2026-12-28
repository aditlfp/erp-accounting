<?php

namespace App\Interfaces\Repositories;

use App\Models\UserLoginSession;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserLoginSessionRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?UserLoginSession;

    public function findByUuid(string $uuid): ?UserLoginSession;

    public function findActiveForUser(int $userId): ?UserLoginSession;

    public function findActiveForSession(int $userId, string $sessionId, string $deviceKey): ?UserLoginSession;

    public function deactivateByUserAndDeviceKey(int $userId, string $deviceKey): void;

    public function deactivateBySessionId(string $sessionId): void;

    public function create(array $attributes): UserLoginSession;

    public function update(UserLoginSession $loginSession, array $attributes): UserLoginSession;

    public function delete(UserLoginSession $loginSession): bool;

    public function touch(UserLoginSession $loginSession, CarbonInterface $lastSeenAt): void;

    public function getForSelect(?string $search = null): Collection;

    public function findActive(array $filters = []): Collection;
}
