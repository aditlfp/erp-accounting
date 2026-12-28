<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['code' => 'SUP-001', 'name' => 'PT Sumber Bahan Prima', 'phone' => '021-4445001', 'email' => 'sales@sumberbahan.co.id', 'address' => 'Jl. Industri Raya No. 12, Bekasi'],
            ['code' => 'SUP-002', 'name' => 'CV Mitra Logistik', 'phone' => '024-7702002', 'email' => 'billing@mitralogistik.id', 'address' => 'Jl. Pemuda No. 19, Semarang'],
            ['code' => 'SUP-003', 'name' => 'PT Teknologi Niaga', 'phone' => '031-9903003', 'email' => 'finance@teknologiniaga.co.id', 'address' => 'Jl. Mayjend Sungkono No. 77, Surabaya'],
            ['code' => 'SUP-004', 'name' => 'PT Prima Kemasan Indonesia', 'phone' => '022-6604004', 'email' => 'ar@primakemasan.co.id', 'address' => 'Jl. Soekarno Hatta No. 101, Bandung'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::query()->updateOrCreate(
                ['code' => $supplier['code']],
                [
                    'uuid' => Supplier::query()->where('code', $supplier['code'])->value('uuid') ?? (string) Str::uuid(),
                    'name' => $supplier['name'],
                    'phone' => $supplier['phone'],
                    'email' => $supplier['email'],
                    'address' => $supplier['address'],
                    'is_active' => true,
                ],
            );
        }
    }
}
