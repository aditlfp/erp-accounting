<?php

namespace Database\Seeders;

use App\Models\TypeAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TypeAccountSeeder extends Seeder
{
    public function run(): void
    {
        $typeAccounts = [
            ['code' => 'AST', 'name' => 'Aset', 'description' => 'Kelompok akun aset lancar dan aset tetap.'],
            ['code' => 'LIA', 'name' => 'Liabilitas', 'description' => 'Kelompok akun kewajiban jangka pendek dan panjang.'],
            ['code' => 'EQT', 'name' => 'Ekuitas', 'description' => 'Kelompok akun modal dan saldo laba.'],
            ['code' => 'REV', 'name' => 'Pendapatan', 'description' => 'Kelompok akun penjualan dan pendapatan lain-lain.'],
            ['code' => 'EXP', 'name' => 'Beban', 'description' => 'Kelompok akun biaya operasional dan non-operasional.'],
        ];

        foreach ($typeAccounts as $typeAccount) {
            TypeAccount::query()->updateOrCreate(
                ['code' => $typeAccount['code']],
                [
                    'uuid' => TypeAccount::query()->where('code', $typeAccount['code'])->value('uuid') ?? (string) Str::uuid(),
                    'name' => $typeAccount['name'],
                    'description' => $typeAccount['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}
