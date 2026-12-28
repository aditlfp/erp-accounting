<?php

namespace App\Services;

use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Interfaces\Repositories\ReceivablePaymentRepositoryInterface;
use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use App\Models\SalesInvoice;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class ReceivableService
{
    private const ACCOUNT_RECEIVABLE_KD = '1-10200';

    private const ACCOUNT_REVENUE_KD = '4-10000';

    private const ACCOUNT_CASH_KD = '1-10000';

    public function __construct(
        private readonly ChartAccountRepositoryInterface $chartAccountRepository,
        private readonly JournalService $journalService,
        private readonly ReceivablePaymentRepositoryInterface $receivablePaymentRepository,
        private readonly SalesInvoiceRepositoryInterface $salesInvoiceRepository,
    ) {}

    public function calculateInvoiceRemainingAmount(float $total, float $paidAmount): float
    {
        return round(max($total - $paidAmount, 0), 2);
    }

    public function determinePaymentStatus(float $total, float $paidAmount): string
    {
        if ($paidAmount <= 0) {
            return 'unpaid';
        }

        if ($paidAmount >= $total) {
            return 'paid';
        }

        return 'partial';
    }

    public function updateReceivableSummary(string $salesInvoiceUuid): SalesInvoice
    {
        $salesInvoice = $this->salesInvoiceRepository->findByUuid($salesInvoiceUuid)
            ?? throw new \InvalidArgumentException('Sales invoice not found.');

        $paidAmount = round(
            (float) $this->receivablePaymentRepository
                ->getBySalesInvoiceUuid($salesInvoiceUuid)
                ->sum('nominal'),
            2,
        );

        if ($paidAmount - (float) $salesInvoice->total > 0.01) {
            throw ValidationException::withMessages([
                'nominal' => 'Total pembayaran tidak boleh melebihi total invoice.',
            ]);
        }

        $remainingAmount = $this->calculateInvoiceRemainingAmount((float) $salesInvoice->total, $paidAmount);
        $status = $this->determinePaymentStatus((float) $salesInvoice->total, $paidAmount);

        return $this->salesInvoiceRepository->update($salesInvoice, [
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'status_paid' => $status,
        ]);
    }

    public function postReceivableJournal(array $attributes): void
    {
        $type = $attributes['type'] ?? null;

        if (in_array($type, ['sales_invoice', 'sales_invoice_adjustment'], true)) {
            $receivableAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_RECEIVABLE_KD);
            $revenueAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_REVENUE_KD);

            if (! $receivableAccount || ! $revenueAccount) {
                throw ValidationException::withMessages([
                    'journal' => 'Akun piutang atau pendapatan belum tersedia untuk posting jurnal invoice.',
                ]);
            }

            $nominal = round((float) ($attributes['nominal'] ?? 0), 2);

            if ($nominal <= 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Nominal jurnal invoice harus lebih besar dari nol.',
                ]);
            }

            $isAdjustmentDecrease = $type === 'sales_invoice_adjustment'
                && (($attributes['direction'] ?? 'increase') === 'decrease');

            $this->journalService->create([
                'tanggal' => $attributes['tanggal'],
                'cabang_id' => $attributes['cabang_id'],
                'jenis_transaksi' => $type,
                'keterangan' => $attributes['keterangan']
                    ?? ($type === 'sales_invoice_adjustment'
                        ? 'Adjustment invoice penjualan '.$attributes['reference_no']
                        : 'Posting invoice penjualan '.$attributes['reference_no']),
                'created_by' => $attributes['created_by'],
                'debit_rows' => [
                    [
                        'chart_account_id' => $isAdjustmentDecrease ? $revenueAccount->uuid : $receivableAccount->uuid,
                        'nominal' => $nominal,
                    ],
                ],
                'credit_rows' => [
                    [
                        'chart_account_id' => $isAdjustmentDecrease ? $receivableAccount->uuid : $revenueAccount->uuid,
                        'nominal' => $nominal,
                    ],
                ],
            ]);

            return;
        }

        if ($type === 'receivable_payment') {
            $cashAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_CASH_KD);
            $receivableAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_RECEIVABLE_KD);

            if (! $cashAccount || ! $receivableAccount) {
                throw ValidationException::withMessages([
                    'journal' => 'Akun kas atau piutang belum tersedia untuk posting jurnal pembayaran.',
                ]);
            }

            $this->journalService->create([
                'tanggal' => $attributes['tanggal'],
                'cabang_id' => $attributes['cabang_id'],
                'jenis_transaksi' => 'receivable_payment',
                'keterangan' => $attributes['keterangan'] ?? 'Penerimaan pembayaran invoice '.$attributes['reference_no'],
                'created_by' => $attributes['created_by'],
                'debit_rows' => [
                    [
                        'chart_account_id' => $cashAccount->uuid,
                        'nominal' => $attributes['nominal'],
                    ],
                ],
                'credit_rows' => [
                    [
                        'chart_account_id' => $receivableAccount->uuid,
                        'nominal' => $attributes['nominal'],
                    ],
                ],
            ]);
        }
    }

    public function isOverdue(SalesInvoice $salesInvoice, ?CarbonInterface $referenceDate = null): bool
    {
        $today = $referenceDate ?? now();

        return $salesInvoice->jatuh_tempo->isBefore($today->startOfDay())
            && (float) $salesInvoice->remaining_amount > 0;
    }
}
