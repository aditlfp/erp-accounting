<?php

namespace Database\Seeders;

use App\Models\HeadOffice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HeadOfficeSeeder extends Seeder
{
    public function run(): void
    {
        $headOffices = [
            [
                'code' => 'HO-JKT',
                'name' => 'Head Office Jakarta',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
                'city' => 'Jakarta',
                'phone' => '021-57990000',
                'email' => 'headoffice@ledgerarchitect.test',
            ],
        ];

        foreach ($headOffices as $headOffice) {
            HeadOffice::query()->updateOrCreate(
                ['code' => $headOffice['code']],
                [
                    'uuid' => HeadOffice::query()->where('code', $headOffice['code'])->value('uuid') ?? (string) Str::uuid(),
                    'name' => $headOffice['name'],
                    'address' => $headOffice['address'],
                    'city' => $headOffice['city'],
                    'phone' => $headOffice['phone'],
                    'email' => $headOffice['email'],
                    'is_active' => true,
                ],
            );
        }
    }
}
