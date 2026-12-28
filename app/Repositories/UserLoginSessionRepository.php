<?php

namespace App\Repositories;

use App\Interfaces\Repositories\UserLoginSessionRepositoryInterface;
use App\Models\UserLoginSession;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class UserLoginSessionRepository implements UserLoginSessionRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($filters)
            ->latest('login_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?UserLoginSession
    {
        return UserLoginSession::query()->find($id);
    }

    public function findByUuid(string $uuid): ?UserLoginSession
    {
        return UserLoginSession::query()->where('uuid', $uuid)->first();
    }

    public function findActiveForUser(int $userId): ?UserLoginSession
    {
        return UserLoginSession::query()
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->latest('login_at')
            ->first();
    }

    public function findActiveForSession(int $userId, string $sessionId, string $deviceKey): ?UserLoginSession
    {
        return UserLoginSession::query()
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->where('device_key', $deviceKey)
            ->where('is_active', true)
            ->first();
    }

    public function deactivateByUserAndDeviceKey(int $userId, string $deviceKey): void
    {
        UserLoginSession::query()
            ->where('user_id', $userId)
            ->where('device_key', $deviceKey)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'logout_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public function deactivateBySessionId(string $sessionId): void
    {
        UserLoginSession::query()
            ->where('session_id', $sessionId)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'logout_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public function create(array $attributes): UserLoginSession
    {
        return UserLoginSession::query()->create([
            'uuid' => (string) Str::uuid(),
            ...$attributes,
        ]);
    }

    public function update(UserLoginSession $loginSession, array $attributes): UserLoginSession
    {
        $loginSession->update($attributes);

        return $loginSession->refresh();
    }

    public function delete(UserLoginSession $loginSession): bool
    {
        return (bool) $loginSession->delete();
    }

    public function touch(UserLoginSession $loginSession, CarbonInterface $lastSeenAt): void
    {
        $loginSession->forceFill([
            'last_seen_at' => $lastSeenAt,
        ])->save();
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->query([
            'search' => $search,
            'is_active' => true,
        ])
            ->latest('login_at')
            ->get()
            ->map(fn (UserLoginSession $loginSession) => [
                'value' => $loginSession->uuid,
                'label' => "{$loginSession->device_key} - {$loginSession->session_id}",
            ]);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->query([...$filters, 'is_active' => true])
            ->latest('login_at')
            ->get();
    }

    private function query(array $filters = []): Builder
    {
        return UserLoginSession::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('device_key', 'like', "%{$search}%")
                        ->orWhere('session_id', 'like', "%{$search}%")
                        ->orWhere('user_agent', 'like', "%{$search}%");
                });
            })
            ->when($filters['user_id'] ?? null, function (Builder $query, int|string $userId): void {
                $query->where('user_id', $userId);
            })
            ->when(array_key_exists('is_active', $filters), function (Builder $query) use ($filters): void {
                $query->where('is_active', (bool) $filters['is_active']);
            });
    }
}
