<?php

namespace App\Interfaces\Services;

use App\Models\User;

interface LoginSessionServiceInterface
{
    public function ensureLoginAllowed(?User $user, string $deviceKey): void;

    public function startSession(User $user, string $deviceKey, string $sessionId, ?string $userAgent = null): void;

    public function endSession(?int $userId, ?string $sessionId, ?string $deviceKey = null): void;

    public function validateAndRefresh(User $user, string $sessionId, string $deviceKey): bool;
}
