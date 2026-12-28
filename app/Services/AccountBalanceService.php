<?php

namespace App\Services;

use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Interfaces\Repositories\JournalDetailRepositoryInterface;
use Illuminate\Validation\ValidationException;

class AccountBalanceService
{
    public function __construct(
        private readonly ChartAccountRepositoryInterface $chartAccountRepository,
        private readonly JournalDetailRepositoryInterface $journalDetailRepository,
    ) {}

    public function calculateAccountBalance(string $chartAccountUuid): array
    {
        $chartAccount = $this->chartAccountRepository->findByUuid($chartAccountUuid)
            ?? throw ValidationException::withMessages([
                'chart_account_id' => 'Akun tidak ditemukan.',
            ]);

        $details = $this->journalDetailRepository->getAll([
            'chart_account_id' => $chartAccountUuid,
        ]);

        $totalDebit = (float) $details
            ->where('posisi', 'debit')
            ->sum('nominal');

        $totalCredit = (float) $details
            ->where('posisi', 'kredit')
            ->sum('nominal');

        $balance = $chartAccount->saldo_normal === 'debit'
            ? $totalDebit - $totalCredit
            : $totalCredit - $totalDebit;

        return [
            'chart_account_uuid' => $chartAccountUuid,
            'saldo_normal' => $chartAccount->saldo_normal,
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),
            'balance' => round($balance, 2),
            'status' => $this->determineBalanceStatus($totalDebit, $totalCredit),
        ];
    }

    public function determineBalanceStatus(float $totalDebit, float $totalCredit): array
    {
        $difference = round($totalDebit - $totalCredit, 2);

        if (abs($difference) < 0.01) {
            return [
                'state' => 'balanced',
                'label' => 'Balanced',
                'variant' => 'success',
                'difference' => 0.0,
            ];
        }

        if ($difference > 0) {
            return [
                'state' => 'debit_excess',
                'label' => 'Debit lebih besar',
                'variant' => 'warning',
                'difference' => $difference,
            ];
        }

        return [
            'state' => 'credit_excess',
            'label' => 'Kredit lebih besar',
            'variant' => 'danger',
            'difference' => abs($difference),
        ];
    }
}
