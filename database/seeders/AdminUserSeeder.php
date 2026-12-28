<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ERP_ADMIN_EMAIL');
        $username = env('ERP_ADMIN_USERNAME');
        $password = env('ERP_ADMIN_PASSWORD');

        if (blank($email) || blank($username) || blank($password)) {
            $this->command?->warn('Admin not seeded. Set ERP_ADMIN_EMAIL, ERP_ADMIN_USERNAME and ERP_ADMIN_PASSWORD.');
            return;
        }

        if (User::where('email', $email)->orWhere('username', $username)->exists()) {
            return;
        }

        $admin = User::create([
            'uuid' => (string) Str::uuid(),
            'name' => 'ERP Administrator',
            'email' => $email,
            'username' => $username,
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $admin->forceFill([
            'email_verified_at' => now(),
        ])->save();

        $admin->syncRoles(['admin']);
    }
}
