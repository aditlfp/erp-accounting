<?php

namespace App\Services;

use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?User
    {
        return $this->userRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->userRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->userRepository->findActive($filters);
    }

    public function create(array $attributes): User
    {
        $username = $attributes['username'] ?? $this->generateUsername(
            $attributes['name'],
            $attributes['email'] ?? null,
        );

        $this->ensureUsernameIsUnique($username);

        return $this->userRepository->create([
            ...$attributes,
            'username' => $username,
            'password' => Hash::make($attributes['password']),
            'is_active' => $attributes['is_active'] ?? true,
        ]);
    }

    public function update(string $uuid, array $attributes): User
    {
        $user = $this->findOrFail($uuid);

        if (array_key_exists('username', $attributes)) {
            $this->ensureUsernameIsUnique($attributes['username'], $user->uuid);
        }

        if (array_key_exists('password', $attributes) && filled($attributes['password'])) {
            $attributes['password'] = Hash::make($attributes['password']);
        } else {
            unset($attributes['password']);
        }

        return $this->userRepository->update($user, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $user = $this->findOrFail($uuid);

        return $this->userRepository->delete($user);
    }

    private function ensureUsernameIsUnique(string $username, ?string $exceptUuid = null): void
    {
        if (! $this->userRepository->usernameExists($username, $exceptUuid)) {
            return;
        }

        throw ValidationException::withMessages([
            'username' => 'Username sudah digunakan.',
        ]);
    }

    private function generateUsername(string $name, ?string $email = null): string
    {
        $baseUsername = Str::lower(
            preg_replace('/[^a-zA-Z0-9]+/', '', $name)
            ?: Str::before((string) $email, '@')
            ?: 'user'
        );

        $username = $baseUsername;
        $suffix = 1;

        while ($this->userRepository->usernameExists($username)) {
            $username = $baseUsername.$suffix;
            $suffix++;
        }

        return $username;
    }

    private function findOrFail(string $uuid): User
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('User not found.');
    }
}
