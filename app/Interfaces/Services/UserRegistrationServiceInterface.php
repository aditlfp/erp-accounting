<?php

namespace App\Interfaces\Services;

use App\Models\User;

interface UserRegistrationServiceInterface
{
    public function register(array $attributes): User;
}
