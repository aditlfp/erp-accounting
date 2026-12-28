<?php

namespace App\Services;

use App\Interfaces\Repositories\UserLoginSessionRepositoryInterface;
use App\Interfaces\Services\LoginSessionServiceInterface;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class LoginSessionService implements LoginSessionServiceInterface
{
    public function __construct(
        private readonly UserLoginSessionRepositoryInterface $loginSessionRepository,
        private readonly ActivityLogService $activityLogService,
    ) {}

    public function ensureLoginAllowed(?User $user, string $deviceKey): void
    {
        if (! $user) {
            return;
        }

        $activeSession = $this->loginSessionRepository->findActiveForUser($user->id);

        if ($activeSession && $activeSession->device_key !== $deviceKey) {
            throw ValidationException::withMessages([
                'email' => __('Akun ini sedang aktif di device lain. Logout terlebih dahulu dari device sebelumnya.'),
            ]);
        }
    }

    public function startSession(User $user, string $deviceKey, string $sessionId, ?string $userAgent = null): void
    {
        $now = now();

        $this->loginSessionRepository->deactivateByUserAndDeviceKey($user->id, $deviceKey);

        $this->loginSessionRepository->create([
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'device_key' => $deviceKey,
            'login_at' => $now,
            'last_seen_at' => $now,
            'user_agent' => $userAgent,
            'is_active' => true,
        ]);

        $this->activityLogService->trackLogin('User login success', [
            'user_id' => $user->uuid,
            'description' => 'User berhasil login.',
        ]);
    }

    public function endSession(?int $userId, ?string $sessionId, ?string $deviceKey = null): void
    {
        if ($sessionId) {
            $this->loginSessionRepository->deactivateBySessionId($sessionId);
        }

        if ($userId && $deviceKey) {
            $this->loginSessionRepository->deactivateByUserAndDeviceKey($userId, $deviceKey);
        }
    }

    public function validateAndRefresh(User $user, string $sessionId, string $deviceKey): bool
    {
        $activeSession = $this->loginSessionRepository->findActiveForSession($user->id, $sessionId, $deviceKey);

        if (! $activeSession) {
            return false;
        }

        $this->loginSessionRepository->touch($activeSession, now());

        return true;
    }
}
