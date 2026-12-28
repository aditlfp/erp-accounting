<?php

namespace Database\Seeders;

use App\Models\ChartAccount;
use App\Models\TypeAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChartAccountSeeder extends Seeder
{
    public function run(): void
    {
        $typeAccounts = TypeAccount::query()->pluck('uuid', 'code');

        $chartAccounts = [
            ['kd_account' => '1-10000', 'nm_account' => 'Kas', 'type_code' => 'AST', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 1, 'keterangan' => 'Kas operasional utama.'],
            ['kd_account' => '1-10100', 'nm_account' => 'Bank BCA', 'type_code' => 'AST', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 2, 'keterangan' => 'Rekening bank utama perusahaan.'],
            ['kd_account' => '1-10200', 'nm_account' => 'Piutang Usaha', 'type_code' => 'AST', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 2, 'keterangan' => 'Tagihan pelanggan yang belum tertagih.'],
            ['kd_account' => '1-10300', 'nm_account' => 'Persediaan Barang Dagang', 'type_code' => 'AST', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 2, 'keterangan' => 'Persediaan barang untuk dijual kembali.'],
            ['kd_account' => '1-20000', 'nm_account' => 'Aset Tetap', 'type_code' => 'AST', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 1, 'keterangan' => 'Kelompok aset tetap perusahaan.'],
            ['kd_account' => '2-10000', 'nm_account' => 'Hutang Usaha', 'type_code' => 'LIA', 'currency' => 'IDR', 'saldo_normal' => 'kredit', 'level' => 1, 'keterangan' => 'Kewajiban kepada supplier.'],
            ['kd_account' => '2-20000', 'nm_account' => 'Hutang Pajak', 'type_code' => 'LIA', 'currency' => 'IDR', 'saldo_normal' => 'kredit', 'level' => 1, 'keterangan' => 'Kewajiban pajak perusahaan.'],
            ['kd_account' => '3-10000', 'nm_account' => 'Modal Disetor', 'type_code' => 'EQT', 'currency' => 'IDR', 'saldo_normal' => 'kredit', 'level' => 1, 'keterangan' => 'Modal awal pemilik.'],
            ['kd_account' => '3-20000', 'nm_account' => 'Laba Ditahan', 'type_code' => 'EQT', 'currency' => 'IDR', 'saldo_normal' => 'kredit', 'level' => 1, 'keterangan' => 'Akumulasi laba bersih ditahan.'],
            ['kd_account' => '4-10000', 'nm_account' => 'Penjualan Produk', 'type_code' => 'REV', 'currency' => 'IDR', 'saldo_normal' => 'kredit', 'level' => 1, 'keterangan' => 'Pendapatan dari penjualan utama.'],
            ['kd_account' => '4-20000', 'nm_account' => 'Pendapatan Lain-lain', 'type_code' => 'REV', 'currency' => 'IDR', 'saldo_normal' => 'kredit', 'level' => 1, 'keterangan' => 'Pendapatan di luar aktivitas utama.'],
            ['kd_account' => '5-10000', 'nm_account' => 'Harga Pokok Penjualan', 'type_code' => 'EXP', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 1, 'keterangan' => 'Biaya pokok barang yang dijual.'],
            ['kd_account' => '5-20000', 'nm_account' => 'Beban Gaji', 'type_code' => 'EXP', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 1, 'keterangan' => 'Biaya gaji karyawan.'],
            ['kd_account' => '5-30000', 'nm_account' => 'Beban Sewa', 'type_code' => 'EXP', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 1, 'keterangan' => 'Biaya sewa kantor dan gudang.'],
            ['kd_account' => '5-40000', 'nm_account' => 'Beban Utilitas', 'type_code' => 'EXP', 'currency' => 'IDR', 'saldo_normal' => 'debit', 'level' => 1, 'keterangan' => 'Biaya listrik, air, dan internet.'],
        ];

        foreach ($chartAccounts as $chartAccount) {
            ChartAccount::query()->updateOrCreate(
                ['kd_account' => $chartAccount['kd_account']],
                [
                    'uuid' => ChartAccount::query()->where('kd_account', $chartAccount['kd_account'])->value('uuid') ?? (string) Str::uuid(),
                    'nm_account' => $chartAccount['nm_account'],
                    'type_account_id' => $typeAccounts[$chartAccount['type_code']],
                    'currency' => $chartAccount['currency'],
                    'saldo_normal' => $chartAccount['saldo_normal'],
                    'level' => $chartAccount['level'],
                    'keterangan' => $chartAccount['keterangan'],
                    'is_active' => true,
                ],
            );
        }
    }
}
