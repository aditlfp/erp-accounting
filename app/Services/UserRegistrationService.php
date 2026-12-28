<?php

namespace App\Services;

use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Interfaces\Services\UserRegistrationServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserRegistrationService implements UserRegistrationServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function register(array $attributes): User
    {
        $baseUsername = Str::lower(
            preg_replace('/[^a-zA-Z0-9]+/', '', $attributes['name'])
            ?: Str::before($attributes['email'], '@')
        );

        $username = $baseUsername;
        $suffix = 1;

        while ($this->userRepository->usernameExists($username)) {
            $username = $baseUsername.$suffix;
            $suffix++;
        }

        return $this->userRepository->create([
            'name' => $attributes['name'],
            'username' => $username,
            'email' => $attributes['email'],
            'password' => Hash::make($attributes['password']),
            'is_active' => true,
        ]);
    }
}
