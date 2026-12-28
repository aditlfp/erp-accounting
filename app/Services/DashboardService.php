<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\ChartAccount;
use App\Models\Customer;
use App\Models\Journal;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getDashboardData(): array
    {
        $totalRevenue = $this->calculateTypeBalance('REV');
        $totalExpense = $this->calculateTypeBalance('EXP');
        $outstandingReceivables = $this->calculateBalanceByAccountKeyword(['piutang']);
        $outstandingPayables = $this->calculateBalanceByAccountKeyword(['hutang']);
        $cashBalance = $this->calculateBalanceByAccountKeyword(['kas', 'bank']);

        return [
            'summaryCards' => [
                [
                    'label' => 'Total Jurnal',
                    'value' => number_format(Journal::query()->count()),
                    'meta' => 'Semua transaksi jurnal tersimpan',
                    'trend' => 'Aktif',
                ],
                [
                    'label' => 'Total Akun',
                    'value' => number_format(ChartAccount::query()->count()),
                    'meta' => 'Chart of accounts aktif',
                    'trend' => 'Akun',
                ],
                [
                    'label' => 'Total Pelanggan',
                    'value' => number_format(Customer::query()->count()),
                    'meta' => 'Data customer siap pakai',
                    'trend' => 'Master',
                ],
                [
                    'label' => 'Total Pemasok',
                    'value' => number_format(Supplier::query()->count()),
                    'meta' => 'Partner pembelian terdaftar',
                    'trend' => 'Master',
                ],
                [
                    'label' => 'Total Cabang',
                    'value' => number_format(Branch::query()->count()),
                    'meta' => 'Jaringan operasional aktif',
                    'trend' => 'Jaringan',
                ],
                [
                    'label' => 'Total Pendapatan',
                    'value' => $this->formatCurrency($totalRevenue),
                    'meta' => 'Akumulasi saldo akun pendapatan',
                    'trend' => 'Laba Rugi',
                ],
                [
                    'label' => 'Total Beban',
                    'value' => $this->formatCurrency($totalExpense),
                    'meta' => 'Akumulasi saldo akun beban',
                    'trend' => 'Laba Rugi',
                ],
                [
                    'label' => 'Total Piutang Berjalan',
                    'value' => $this->formatCurrency($outstandingReceivables),
                    'meta' => 'Berdasarkan akun piutang',
                    'trend' => 'Piutang',
                ],
                [
                    'label' => 'Total Utang Berjalan',
                    'value' => $this->formatCurrency($outstandingPayables),
                    'meta' => 'Berdasarkan akun hutang',
                    'trend' => 'Utang',
                ],
                [
                    'label' => 'Saldo Kas',
                    'value' => $this->formatCurrency($cashBalance),
                    'meta' => 'Saldo akun kas dan bank',
                    'trend' => 'Kas',
                ],
            ],
            'invoiceSummary' => [
                'unpaid' => [
                    'count' => 0,
                    'amount' => 0.0,
                    'description' => 'Ringkasan invoice akan aktif setelah modul penjualan dan pembelian dibuat.',
                ],
                'dueSoon' => [
                    'count' => 0,
                    'amount' => 0.0,
                    'description' => 'Belum ada perhitungan jatuh tempo karena modul invoice belum tersedia.',
                ],
            ],
            'latestActivities' => $this->latestActivities(),
            'quickActions' => [
                ['label' => 'Jurnal Baru', 'route' => route('journals.create'), 'variant' => 'primary'],
                ['label' => 'Bagan Akun', 'route' => route('master-data.chart-accounts.index'), 'variant' => 'secondary'],
                ['label' => 'Pelanggan', 'route' => route('master-data.customers.index'), 'variant' => 'secondary'],
                ['label' => 'Pemasok', 'route' => route('master-data.suppliers.index'), 'variant' => 'secondary'],
                ['label' => 'Cabang', 'route' => route('master-data.branches.index'), 'variant' => 'secondary'],
            ],
            'cashFlowChart' => $this->cashFlowChart(),
            'profitLossChart' => $this->profitLossChart(),
            'receivablesPayablesChart' => $this->receivablesPayablesChart($outstandingReceivables, $outstandingPayables),
        ];
    }

    private function calculateTypeBalance(string $typeCode): float
    {
        $row = DB::table('journal_details as jd')
            ->join('chart_accounts as ca', 'ca.uuid', '=', 'jd.chart_account_id')
            ->join('type_accounts as ta', 'ta.uuid', '=', 'ca.type_account_id')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN jd.posisi = 'debit' THEN jd.nominal ELSE 0 END), 0) as total_debit,
                COALESCE(SUM(CASE WHEN jd.posisi = 'kredit' THEN jd.nominal ELSE 0 END), 0) as total_credit
            ")
            ->where('ta.code', $typeCode)
            ->first();

        $totalDebit = (float) ($row->total_debit ?? 0);
        $totalCredit = (float) ($row->total_credit ?? 0);

        return round(
            $typeCode === 'REV'
                ? $totalCredit - $totalDebit
                : $totalDebit - $totalCredit,
            2,
        );
    }

    private function calculateBalanceByAccountKeyword(array $keywords): float
    {
        $accounts = DB::table('chart_accounts as ca')
            ->leftJoin('journal_details as jd', 'jd.chart_account_id', '=', 'ca.uuid')
            ->select(
                'ca.uuid',
                'ca.saldo_normal',
                'ca.nm_account',
            )
            ->selectRaw("
                COALESCE(SUM(CASE WHEN jd.posisi = 'debit' THEN jd.nominal ELSE 0 END), 0) as total_debit,
                COALESCE(SUM(CASE WHEN jd.posisi = 'kredit' THEN jd.nominal ELSE 0 END), 0) as total_credit
            ")
            ->where(function ($query) use ($keywords): void {
                foreach ($keywords as $keyword) {
                    $query->orWhere('ca.nm_account', 'like', '%' . $keyword . '%');
                }
            })
            ->groupBy('ca.uuid', 'ca.saldo_normal', 'ca.nm_account')
            ->get();

        return round($accounts->sum(function (object $account): float {
            $totalDebit = (float) $account->total_debit;
            $totalCredit = (float) $account->total_credit;

            return $account->saldo_normal === 'debit'
                ? $totalDebit - $totalCredit
                : $totalCredit - $totalDebit;
        }), 2);
    }

    private function latestActivities(): Collection
    {
        $journalActivities = Journal::query()
            ->with(['branch', 'user'])
            ->latest('created_at')
            ->take(6)
            ->get()
            ->map(fn(Journal $journal) => [
                'title' => 'Jurnal ' . $journal->no_trans . ' dibuat',
                'description' => trim(($journal->branch?->name ? $journal->branch->name . ' - ' : '') . ($journal->keterangan ?: str($journal->jenis_transaksi)->replace('_', ' ')->title())),
                'time' => $journal->created_at,
                'badge' => 'Jurnal',
            ]);

        $customerActivities = Customer::query()
            ->latest('created_at')
            ->take(2)
            ->get()
            ->map(fn(Customer $customer) => [
                'title' => 'Pelanggan ' . $customer->name . ' ditambahkan',
                'description' => $customer->code . ' - ' . $customer->email,
                'time' => $customer->created_at,
                'badge' => 'Pelanggan',
            ]);

        $supplierActivities = Supplier::query()
            ->latest('created_at')
            ->take(2)
            ->get()
            ->map(fn(Supplier $supplier) => [
                'title' => 'Pemasok ' . $supplier->name . ' ditambahkan',
                'description' => $supplier->code . ' - ' . $supplier->email,
                'time' => $supplier->created_at,
                'badge' => 'Pemasok',
            ]);

        $userActivities = User::query()
            ->latest('created_at')
            ->take(2)
            ->get()
            ->map(fn(User $user) => [
                'title' => 'Pengguna ' . $user->name . ' siap digunakan',
                'description' => $user->username . ' - ' . $user->email,
                'time' => $user->created_at,
                'badge' => 'Pengguna',
            ]);

        return collect()
            ->merge($journalActivities)
            ->merge($customerActivities)
            ->merge($supplierActivities)
            ->merge($userActivities)
            ->sortByDesc('time')
            ->take(8)
            ->values();
    }

    private function cashFlowChart(): array
    {
        $months = $this->lastSixMonths();
        $rawRows = DB::table('journal_details as jd')
            ->join('journals as j', 'j.uuid', '=', 'jd.journal_id')
            ->join('chart_accounts as ca', 'ca.uuid', '=', 'jd.chart_account_id')
            ->select('j.tanggal', 'jd.posisi', 'jd.nominal')
            ->where(function ($query): void {
                $query->where('ca.nm_account', 'like', '%kas%')
                    ->orWhere('ca.nm_account', 'like', '%bank%');
            })
            ->whereDate('j.tanggal', '>=', Carbon::now()->startOfMonth()->subMonths(5))
            ->get()
            ->groupBy(fn(object $row): string => Carbon::parse($row->tanggal)->format('Y-m'));

        $points = $months->map(function (Carbon $month) use ($rawRows): array {
            $key = $month->format('Y-m');
            $monthRows = collect($rawRows->get($key, []));

            return [
                'label' => $month->format('M'),
                'inflow' => round((float) $monthRows->where('posisi', 'debit')->sum('nominal'), 2),
                'outflow' => round((float) $monthRows->where('posisi', 'kredit')->sum('nominal'), 2),
            ];
        });

        return [
            'points' => $points,
            'max' => max(1, (float) $points->flatMap(fn(array $point) => [$point['inflow'], $point['outflow']])->max()),
        ];
    }

    private function profitLossChart(): array
    {
        $months = $this->lastSixMonths();

        $rows = DB::table('journal_details as jd')
            ->join('journals as j', 'j.uuid', '=', 'jd.journal_id')
            ->join('chart_accounts as ca', 'ca.uuid', '=', 'jd.chart_account_id')
            ->join('type_accounts as ta', 'ta.uuid', '=', 'ca.type_account_id')
            ->select('j.tanggal', 'ta.code as type_code', 'jd.posisi', 'jd.nominal')
            ->whereIn('ta.code', ['REV', 'EXP'])
            ->whereDate('j.tanggal', '>=', Carbon::now()->startOfMonth()->subMonths(5))
            ->get()
            ->groupBy(fn(object $row): string => Carbon::parse($row->tanggal)->format('Y-m'));

        $points = $months->map(function (Carbon $month) use ($rows): array {
            $monthRows = collect($rows->get($month->format('Y-m'), []));
            $revenueRows = $monthRows->where('type_code', 'REV');
            $expenseRows = $monthRows->where('type_code', 'EXP');

            $revenue = round(
                (float) $revenueRows->where('posisi', 'kredit')->sum('nominal')
                    - (float) $revenueRows->where('posisi', 'debit')->sum('nominal'),
                2,
            );
            $expense = round(
                (float) $expenseRows->where('posisi', 'debit')->sum('nominal')
                    - (float) $expenseRows->where('posisi', 'kredit')->sum('nominal'),
                2,
            );
            $profit = round($revenue - $expense, 2);

            return [
                'label' => $month->format('M'),
                'profit' => $profit,
            ];
        });

        return [
            'points' => $points,
            'max' => max(1, (float) $points->map(fn(array $point) => abs($point['profit']))->max()),
        ];
    }

    private function receivablesPayablesChart(float $receivables, float $payables): array
    {
        $max = max(1, $receivables, $payables);

        return [
            'points' => collect([
                ['label' => 'Piutang', 'value' => $receivables, 'variant' => 'blue'],
                ['label' => 'Utang', 'value' => $payables, 'variant' => 'slate'],
            ]),
            'max' => $max,
        ];
    }

    private function lastSixMonths(): Collection
    {
        return collect(range(5, 0, -1))
            ->map(fn(int $offset) => Carbon::now()->startOfMonth()->subMonths($offset))
            ->push(Carbon::now()->startOfMonth());
    }

    private function formatCurrency(float $amount): string
    {
        return 'Rp ' . number_format($amount, 2, ',', '.');
    }
}
