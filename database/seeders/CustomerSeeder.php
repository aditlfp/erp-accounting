<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['code' => 'CUS-001', 'name' => 'PT Maju Jaya Abadi', 'phone' => '021-5551001', 'email' => 'finance@majujaya.co.id', 'address' => 'Jl. Sudirman No. 15, Jakarta Pusat'],
            ['code' => 'CUS-002', 'name' => 'CV Sinar Nusantara', 'phone' => '022-7002002', 'email' => 'ap@sinar-nusantara.co.id', 'address' => 'Jl. Asia Afrika No. 88, Bandung'],
            ['code' => 'CUS-003', 'name' => 'PT Karya Digital Indonesia', 'phone' => '031-8803003', 'email' => 'accounting@karyadigital.id', 'address' => 'Jl. Basuki Rahmat No. 21, Surabaya'],
            ['code' => 'CUS-004', 'name' => 'PT Retail Sentosa', 'phone' => '061-4504004', 'email' => 'purchasing@retailsentosa.co.id', 'address' => 'Jl. Gatot Subroto No. 45, Medan'],
        ];

        foreach ($customers as $customer) {
            Customer::query()->updateOrCreate(
                ['code' => $customer['code']],
                [
                    'uuid' => Customer::query()->where('code', $customer['code'])->value('uuid') ?? (string) Str::uuid(),
                    'name' => $customer['name'],
                    'phone' => $customer['phone'],
                    'email' => $customer['email'],
                    'address' => $customer['address'],
                    'is_active' => true,
                ],
            );
        }
    }
}
