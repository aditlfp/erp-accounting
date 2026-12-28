<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\HeadOffice;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $headOfficeId = HeadOffice::query()->where('code', 'HO-JKT')->value('uuid');
        $regionIds = Region::query()->pluck('uuid', 'code');

        $branches = [
            [
                'code' => 'BR-JKT-01',
                'name' => 'Cabang Jakarta Pusat',
                'region_code' => 'REG-WEST',
                'address' => 'Jl. Thamrin No. 10, Jakarta Pusat',
                'phone' => '021-3901001',
                'email' => 'jakarta.pusat@ledgerarchitect.test',
            ],
            [
                'code' => 'BR-BDG-01',
                'name' => 'Cabang Bandung',
                'region_code' => 'REG-WEST',
                'address' => 'Jl. Braga No. 25, Bandung',
                'phone' => '022-4202002',
                'email' => 'bandung@ledgerarchitect.test',
            ],
            [
                'code' => 'BR-SBY-01',
                'name' => 'Cabang Surabaya',
                'region_code' => 'REG-CENTRAL',
                'address' => 'Jl. Tunjungan No. 80, Surabaya',
                'phone' => '031-5453003',
                'email' => 'surabaya@ledgerarchitect.test',
            ],
            [
                'code' => 'BR-MKS-01',
                'name' => 'Cabang Makassar',
                'region_code' => 'REG-EAST',
                'address' => 'Jl. Ahmad Yani No. 40, Makassar',
                'phone' => '0411-8704004',
                'email' => 'makassar@ledgerarchitect.test',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::query()->updateOrCreate(
                ['code' => $branch['code']],
                [
                    'uuid' => Branch::query()->where('code', $branch['code'])->value('uuid') ?? (string) Str::uuid(),
                    'head_office_id' => $headOfficeId,
                    'region_id' => $regionIds[$branch['region_code']],
                    'name' => $branch['name'],
                    'address' => $branch['address'],
                    'phone' => $branch['phone'],
                    'email' => $branch['email'],
                    'is_active' => true,
                ],
            );
        }
    }
}
