<?php

namespace App\Services;

use App\Models\JournalDetail;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ReportService
{
    public const REPORT_KEYS = [
        'opening-balance',
        'ending-balance',
        'general-ledger',
        'cash-flow',
        'profit-and-loss',
        'balance-sheet',
        'consolidated-balance-sheet',
        'consolidated-profit-and-loss',
    ];

    public function getReport(string $reportKey, array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);
        $data = match ($reportKey) {
            'opening-balance' => $this->openingBalance($filters, $period),
            'ending-balance' => $this->endingBalance($filters, $period),
            'general-ledger' => $this->generalLedger($filters, $period),
            'cash-flow' => $this->cashFlow($filters, $period),
            'profit-and-loss' => $this->profitAndLoss($filters, $period),
            'balance-sheet' => $this->balanceSheet($filters, $period),
            'consolidated-balance-sheet' => $this->consolidatedBalanceSheet($filters, $period),
            'consolidated-profit-and-loss' => $this->consolidatedProfitAndLoss($filters, $period),
            default => throw ValidationException::withMessages(['report' => 'Jenis report tidak dikenali.']),
        };

        return [
            ...$data,
            'reportKey' => $reportKey,
            'period' => $period,
            'filters' => $filters,
        ];
    }

    private function openingBalance(array $filters, array $period): array
    {
        $asOfDate = $period['from']->copy()->subDay();
        $entries = $this->fetchEntries([
            ...$filters,
            'date_to' => $asOfDate->toDateString(),
        ]);
        $balances = $this->accountBalances($entries);

        return [
            'title' => 'Opening Balance',
            'description' => 'Saldo awal akun sebelum periode laporan dimulai.',
            'rows' => $balances,
            'summary' => $this->balanceSummary($balances),
            'asOfDate' => $asOfDate,
        ];
    }

    private function endingBalance(array $filters, array $period): array
    {
        $entries = $this->fetchEntries([
            ...$filters,
            'date_to' => $period['to']->toDateString(),
        ]);
        $balances = $this->accountBalances($entries);

        return [
            'title' => 'Ending Balance',
            'description' => 'Saldo akhir akun sampai tanggal akhir periode laporan.',
            'rows' => $balances,
            'summary' => $this->balanceSummary($balances),
            'asOfDate' => $period['to'],
        ];
    }

    private function generalLedger(array $filters, array $period): array
    {
        $ledgerFilters = [
            ...$filters,
            'date_from' => $period['from']->toDateString(),
            'date_to' => $period['to']->toDateString(),
        ];

        $rows = $this->fetchEntries($ledgerFilters)
            ->sortBy([
                ['tanggal', 'asc'],
                ['no_trans', 'asc'],
                ['detail_id', 'asc'],
            ])
            ->values();

        $openingBalance = $this->openingLedgerBalance($filters, $period);
        $runningBalance = $openingBalance;

        $ledgerRows = $rows->map(function (array $row) use (&$runningBalance): array {
            $runningBalance = round($runningBalance + $row['debit'] - $row['credit'], 2);

            return [
                'date' => $row['tanggal'],
                'transaction_no' => $row['no_trans'],
                'description' => $row['keterangan'],
                'debit' => $row['debit'],
                'credit' => $row['credit'],
                'running_balance' => $runningBalance,
            ];
        });

        return [
            'title' => 'General Ledger',
            'description' => 'Pergerakan jurnal detail dengan saldo berjalan sesuai filter periode.',
            'rows' => $ledgerRows,
            'summary' => [
                'opening_balance' => round($openingBalance, 2),
                'total_debit' => round((float) $ledgerRows->sum('debit'), 2),
                'total_credit' => round((float) $ledgerRows->sum('credit'), 2),
                'ending_balance' => round($runningBalance, 2),
            ],
        ];
    }

    private function cashFlow(array $filters, array $period): array
    {
        $cashAccountCodes = ['1-10000', '1-10100'];

        $openingEntries = $this->fetchEntries([
            ...$filters,
            'date_to' => $period['from']->copy()->subDay()->toDateString(),
            'account_codes' => $cashAccountCodes,
        ]);
        $openingCash = round((float) $openingEntries->sum(fn (array $row) => $row['debit'] - $row['credit']), 2);

        $periodEntries = $this->fetchEntries([
            ...$filters,
            'date_from' => $period['from']->toDateString(),
            'date_to' => $period['to']->toDateString(),
            'account_codes' => $cashAccountCodes,
        ]);

        $grouped = $periodEntries
            ->groupBy(fn (array $row) => $row['jenis_transaksi'] ?: 'other')
            ->map(function (Collection $rows, string $transactionType): array {
                $inflow = round((float) $rows->sum('debit'), 2);
                $outflow = round((float) $rows->sum('credit'), 2);

                return [
                    'transaction_type' => str($transactionType)->replace('_', ' ')->title()->toString(),
                    'inflow' => $inflow,
                    'outflow' => $outflow,
                    'net' => round($inflow - $outflow, 2),
                ];
            })
            ->values();

        $totalInflow = round((float) $grouped->sum('inflow'), 2);
        $totalOutflow = round((float) $grouped->sum('outflow'), 2);
        $netCashFlow = round($totalInflow - $totalOutflow, 2);
        $endingCash = round($openingCash + $netCashFlow, 2);

        return [
            'title' => 'Cash Flow',
            'description' => 'Arus masuk dan keluar kas/bank berdasarkan jurnal periode terpilih.',
            'rows' => $grouped,
            'summary' => [
                'opening_cash' => $openingCash,
                'total_inflow' => $totalInflow,
                'total_outflow' => $totalOutflow,
                'net_cash_flow' => $netCashFlow,
                'ending_cash' => $endingCash,
            ],
        ];
    }

    private function profitAndLoss(array $filters, array $period): array
    {
        $entries = $this->fetchEntries([
            ...$filters,
            'date_from' => $period['from']->toDateString(),
            'date_to' => $period['to']->toDateString(),
        ]);

        $revenueRows = $entries->filter(fn (array $row) => $row['type_code'] === 'REV');
        $expenseRows = $entries->filter(fn (array $row) => $row['type_code'] === 'EXP');

        $totalPendapatan = round(
            (float) $revenueRows->sum(fn (array $row) => $row['credit'] - $row['debit']),
            2,
        );
        $totalBiaya = round(
            (float) $expenseRows->sum(fn (array $row) => $row['debit'] - $row['credit']),
            2,
        );

        $labaRugi = round($totalPendapatan - $totalBiaya, 2);

        return [
            'title' => 'Profit and Loss',
            'description' => 'Ringkasan pendapatan dan biaya untuk periode laporan.',
            'summary' => [
                'total_pendapatan' => $totalPendapatan,
                'total_biaya' => $totalBiaya,
                'laba_rugi' => $labaRugi,
            ],
            'formula' => 'laba_rugi = total_pendapatan - total_biaya',
            'rows' => [
                'revenues' => $this->groupAccounts($revenueRows, fn (array $row) => $row['credit'] - $row['debit']),
                'expenses' => $this->groupAccounts($expenseRows, fn (array $row) => $row['debit'] - $row['credit']),
            ],
        ];
    }

    private function balanceSheet(array $filters, array $period): array
    {
        $entries = $this->fetchEntries([
            ...$filters,
            'date_to' => $period['to']->toDateString(),
        ]);

        $assets = round(
            (float) $entries
                ->filter(fn (array $row) => $row['type_code'] === 'AST')
                ->sum(fn (array $row) => $row['debit'] - $row['credit']),
            2,
        );

        $liabilities = round(
            (float) $entries
                ->filter(fn (array $row) => $row['type_code'] === 'LIA')
                ->sum(fn (array $row) => $row['credit'] - $row['debit']),
            2,
        );

        $equityBase = round(
            (float) $entries
                ->filter(fn (array $row) => $row['type_code'] === 'EQT')
                ->sum(fn (array $row) => $row['credit'] - $row['debit']),
            2,
        );

        $revenueCumulative = round(
            (float) $entries
                ->filter(fn (array $row) => $row['type_code'] === 'REV')
                ->sum(fn (array $row) => $row['credit'] - $row['debit']),
            2,
        );
        $expenseCumulative = round(
            (float) $entries
                ->filter(fn (array $row) => $row['type_code'] === 'EXP')
                ->sum(fn (array $row) => $row['debit'] - $row['credit']),
            2,
        );

        $labaRugi = round($revenueCumulative - $expenseCumulative, 2);
        $modal = round($equityBase + $labaRugi, 2);
        $rightSide = round($liabilities + $modal, 2);

        return [
            'title' => 'Balance Sheet',
            'description' => 'Posisi aktiva, hutang, dan modal sampai akhir periode laporan.',
            'summary' => [
                'aktiva' => $assets,
                'hutang' => $liabilities,
                'modal' => $modal,
                'selisih' => round($assets - $rightSide, 2),
            ],
            'formula' => 'aktiva = hutang + modal',
        ];
    }

    private function consolidatedBalanceSheet(array $filters, array $period): array
    {
        $entries = $this->fetchEntries([
            ...$filters,
            'date_to' => $period['to']->toDateString(),
        ]);

        $rows = $entries
            ->groupBy('cabang_id')
            ->map(function (Collection $branchRows): array {
                $assets = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'AST')
                        ->sum(fn (array $row) => $row['debit'] - $row['credit']),
                    2,
                );
                $liabilities = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'LIA')
                        ->sum(fn (array $row) => $row['credit'] - $row['debit']),
                    2,
                );
                $equityBase = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'EQT')
                        ->sum(fn (array $row) => $row['credit'] - $row['debit']),
                    2,
                );
                $revenue = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'REV')
                        ->sum(fn (array $row) => $row['credit'] - $row['debit']),
                    2,
                );
                $expense = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'EXP')
                        ->sum(fn (array $row) => $row['debit'] - $row['credit']),
                    2,
                );
                $modal = round($equityBase + ($revenue - $expense), 2);

                return [
                    'branch_name' => $branchRows->first()['branch_name'] ?? '-',
                    'aktiva' => $assets,
                    'hutang' => $liabilities,
                    'modal' => $modal,
                    'selisih' => round($assets - ($liabilities + $modal), 2),
                ];
            })
            ->values();

        return [
            'title' => 'Consolidated Balance Sheet',
            'description' => 'Konsolidasi neraca per cabang pada akhir periode laporan.',
            'rows' => $rows,
            'summary' => [
                'aktiva' => round((float) $rows->sum('aktiva'), 2),
                'hutang' => round((float) $rows->sum('hutang'), 2),
                'modal' => round((float) $rows->sum('modal'), 2),
                'selisih' => round((float) $rows->sum('selisih'), 2),
            ],
            'formula' => 'aktiva = hutang + modal',
        ];
    }

    private function consolidatedProfitAndLoss(array $filters, array $period): array
    {
        $entries = $this->fetchEntries([
            ...$filters,
            'date_from' => $period['from']->toDateString(),
            'date_to' => $period['to']->toDateString(),
        ]);

        $rows = $entries
            ->groupBy('cabang_id')
            ->map(function (Collection $branchRows): array {
                $pendapatan = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'REV')
                        ->sum(fn (array $row) => $row['credit'] - $row['debit']),
                    2,
                );
                $biaya = round(
                    (float) $branchRows
                        ->filter(fn (array $row) => $row['type_code'] === 'EXP')
                        ->sum(fn (array $row) => $row['debit'] - $row['credit']),
                    2,
                );

                return [
                    'branch_name' => $branchRows->first()['branch_name'] ?? '-',
                    'total_pendapatan' => $pendapatan,
                    'total_biaya' => $biaya,
                    'laba_rugi' => round($pendapatan - $biaya, 2),
                ];
            })
            ->values();

        return [
            'title' => 'Consolidated Profit and Loss',
            'description' => 'Konsolidasi laba rugi per cabang untuk periode laporan.',
            'rows' => $rows,
            'summary' => [
                'total_pendapatan' => round((float) $rows->sum('total_pendapatan'), 2),
                'total_biaya' => round((float) $rows->sum('total_biaya'), 2),
                'laba_rugi' => round((float) $rows->sum('laba_rugi'), 2),
            ],
            'formula' => 'laba_rugi = total_pendapatan - total_biaya',
        ];
    }

    private function resolvePeriod(array $filters): array
    {
        if (filled($filters['period'] ?? null) && blank($filters['date_from'] ?? null) && blank($filters['date_to'] ?? null)) {
            $period = Carbon::parse((string) $filters['period'].'-01');

            return [
                'from' => $period->copy()->startOfMonth(),
                'to' => $period->copy()->endOfMonth(),
                'label' => $period->format('F Y'),
            ];
        }

        $from = filled($filters['date_from'] ?? null)
            ? Carbon::parse((string) $filters['date_from'])->startOfDay()
            : now()->copy()->startOfMonth();
        $to = filled($filters['date_to'] ?? null)
            ? Carbon::parse((string) $filters['date_to'])->endOfDay()
            : now()->copy()->endOfDay();

        if ($to->lessThan($from)) {
            throw ValidationException::withMessages([
                'date_to' => 'Tanggal akhir periode tidak boleh lebih kecil dari tanggal awal.',
            ]);
        }

        return [
            'from' => $from,
            'to' => $to,
            'label' => $from->format('d M Y').' - '.$to->format('d M Y'),
        ];
    }

    private function fetchEntries(array $filters): Collection
    {
        return JournalDetail::query()
            ->join('journals as j', 'j.uuid', '=', 'journal_details.journal_id')
            ->join('chart_accounts as ca', 'ca.uuid', '=', 'journal_details.chart_account_id')
            ->leftJoin('type_accounts as ta', 'ta.uuid', '=', 'ca.type_account_id')
            ->leftJoin('branches as b', 'b.uuid', '=', 'j.cabang_id')
            ->when($filters['cabang_id'] ?? null, fn ($query, $branchId) => $query->where('j.cabang_id', $branchId))
            ->when($filters['chart_account_id'] ?? null, fn ($query, $accountId) => $query->where('ca.uuid', $accountId))
            ->when($filters['account_codes'] ?? null, fn ($query, $codes) => $query->whereIn('ca.kd_account', (array) $codes))
            ->when($filters['date_from'] ?? null, fn ($query, $dateFrom) => $query->whereDate('j.tanggal', '>=', $dateFrom))
            ->when($filters['date_to'] ?? null, fn ($query, $dateTo) => $query->whereDate('j.tanggal', '<=', $dateTo))
            ->select([
                'journal_details.id as detail_id',
                'j.tanggal',
                'j.no_trans',
                'j.jenis_transaksi',
                'j.keterangan',
                'j.cabang_id',
                'journal_details.posisi',
                'journal_details.nominal',
                'ca.uuid as chart_account_id',
                'ca.kd_account',
                'ca.nm_account',
                'ca.saldo_normal',
                'ta.code as type_code',
                'b.name as branch_name',
            ])
            ->get()
            ->map(function ($row): array {
                $nominal = round((float) $row->nominal, 2);

                return [
                    'detail_id' => (int) $row->detail_id,
                    'tanggal' => Carbon::parse($row->tanggal)->format('Y-m-d'),
                    'no_trans' => (string) $row->no_trans,
                    'jenis_transaksi' => (string) ($row->jenis_transaksi ?? ''),
                    'keterangan' => (string) ($row->keterangan ?? ''),
                    'cabang_id' => (string) ($row->cabang_id ?? ''),
                    'branch_name' => (string) ($row->branch_name ?? '-'),
                    'chart_account_id' => (string) $row->chart_account_id,
                    'kd_account' => (string) $row->kd_account,
                    'nm_account' => (string) $row->nm_account,
                    'saldo_normal' => (string) $row->saldo_normal,
                    'type_code' => (string) ($row->type_code ?? ''),
                    'debit' => $row->posisi === 'debit' ? $nominal : 0.0,
                    'credit' => $row->posisi === 'kredit' ? $nominal : 0.0,
                ];
            });
    }

    private function accountBalances(Collection $entries): Collection
    {
        return $entries
            ->groupBy('chart_account_id')
            ->map(function (Collection $rows): array {
                $first = $rows->first();
                $sumDebit = round((float) $rows->sum('debit'), 2);
                $sumCredit = round((float) $rows->sum('credit'), 2);
                $balance = $first['saldo_normal'] === 'debit'
                    ? round($sumDebit - $sumCredit, 2)
                    : round($sumCredit - $sumDebit, 2);

                [$debitBalance, $creditBalance] = $this->splitBalance($balance, $first['saldo_normal']);

                return [
                    'kd_account' => $first['kd_account'],
                    'nm_account' => $first['nm_account'],
                    'type_code' => $first['type_code'],
                    'debit' => $debitBalance,
                    'credit' => $creditBalance,
                    'balance' => round($balance, 2),
                ];
            })
            ->sortBy('kd_account')
            ->values();
    }

    private function splitBalance(float $balance, string $normalBalance): array
    {
        if ($balance >= 0) {
            return $normalBalance === 'debit'
                ? [round($balance, 2), 0.0]
                : [0.0, round($balance, 2)];
        }

        return $normalBalance === 'debit'
            ? [0.0, round(abs($balance), 2)]
            : [round(abs($balance), 2), 0.0];
    }

    private function balanceSummary(Collection $rows): array
    {
        return [
            'total_debit' => round((float) $rows->sum('debit'), 2),
            'total_credit' => round((float) $rows->sum('credit'), 2),
            'net_balance' => round((float) ($rows->sum('debit') - $rows->sum('credit')), 2),
        ];
    }

    private function groupAccounts(Collection $rows, callable $valueResolver): Collection
    {
        return $rows
            ->groupBy('chart_account_id')
            ->map(function (Collection $accountRows) use ($valueResolver): array {
                $first = $accountRows->first();

                return [
                    'kd_account' => $first['kd_account'],
                    'nm_account' => $first['nm_account'],
                    'amount' => round((float) $accountRows->sum($valueResolver), 2),
                ];
            })
            ->sortBy('kd_account')
            ->values();
    }

    private function openingLedgerBalance(array $filters, array $period): float
    {
        $openingEntries = $this->fetchEntries([
            ...$filters,
            'date_to' => $period['from']->copy()->subDay()->toDateString(),
        ]);

        return round((float) $openingEntries->sum(fn (array $row) => $row['debit'] - $row['credit']), 2);
    }
}
