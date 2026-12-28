<?php

namespace App\Services;

use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Interfaces\Repositories\PayablePaymentRepositoryInterface;
use App\Interfaces\Repositories\PurchaseInvoiceRepositoryInterface;
use App\Models\PurchaseInvoice;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class PayableService
{
    private const ACCOUNT_PAYABLE_KD = '2-10000';

    private const ACCOUNT_EXPENSE_KD = '5-10000';

    private const ACCOUNT_CASH_KD = '1-10000';

    public function __construct(
        private readonly ChartAccountRepositoryInterface $chartAccountRepository,
        private readonly JournalService $journalService,
        private readonly PayablePaymentRepositoryInterface $payablePaymentRepository,
        private readonly PurchaseInvoiceRepositoryInterface $purchaseInvoiceRepository,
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

    public function calculateAgingBucket(PurchaseInvoice $purchaseInvoice, ?CarbonInterface $referenceDate = null): string
    {
        $today = $referenceDate ?? now();

        if (! $this->isOverdue($purchaseInvoice, $today)) {
            return 'current';
        }

        $daysPastDue = $purchaseInvoice->jatuh_tempo->diffInDays($today, false);

        if ($daysPastDue <= 30) {
            return '1_30';
        }

        if ($daysPastDue <= 60) {
            return '31_60';
        }

        if ($daysPastDue <= 90) {
            return '61_90';
        }

        return '90_plus';
    }

    public function updatePayableSummary(string $purchaseInvoiceUuid): PurchaseInvoice
    {
        $purchaseInvoice = $this->purchaseInvoiceRepository->findByUuid($purchaseInvoiceUuid)
            ?? throw new \InvalidArgumentException('Purchase invoice not found.');

        $paidAmount = round(
            (float) $this->payablePaymentRepository
                ->getByPurchaseInvoiceUuid($purchaseInvoiceUuid)
                ->sum('nominal'),
            2,
        );

        if ($paidAmount - (float) $purchaseInvoice->total > 0.01) {
            throw ValidationException::withMessages([
                'nominal' => 'Total pembayaran tidak boleh melebihi total invoice pembelian.',
            ]);
        }

        $remainingAmount = $this->calculateInvoiceRemainingAmount((float) $purchaseInvoice->total, $paidAmount);
        $status = $this->determinePaymentStatus((float) $purchaseInvoice->total, $paidAmount);

        return $this->purchaseInvoiceRepository->update($purchaseInvoice, [
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'status_paid' => $status,
        ]);
    }

    public function postPayableJournal(array $attributes): void
    {
        $type = $attributes['type'] ?? null;

        if (in_array($type, ['purchase_invoice', 'purchase_invoice_adjustment'], true)) {
            $payableAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_PAYABLE_KD);
            $expenseAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_EXPENSE_KD);

            if (! $payableAccount || ! $expenseAccount) {
                throw ValidationException::withMessages([
                    'journal' => 'Akun hutang atau beban belum tersedia untuk posting jurnal invoice pembelian.',
                ]);
            }

            $nominal = round((float) ($attributes['nominal'] ?? 0), 2);

            if ($nominal <= 0) {
                throw ValidationException::withMessages([
                    'nominal' => 'Nominal jurnal invoice pembelian harus lebih besar dari nol.',
                ]);
            }

            $isAdjustmentDecrease = $type === 'purchase_invoice_adjustment'
                && (($attributes['direction'] ?? 'increase') === 'decrease');

            $this->journalService->create([
                'tanggal' => $attributes['tanggal'],
                'cabang_id' => $attributes['cabang_id'],
                'jenis_transaksi' => $type,
                'keterangan' => $attributes['keterangan']
                    ?? ($type === 'purchase_invoice_adjustment'
                        ? 'Adjustment invoice pembelian '.$attributes['reference_no']
                        : 'Posting invoice pembelian '.$attributes['reference_no']),
                'created_by' => $attributes['created_by'],
                'debit_rows' => [
                    [
                        'chart_account_id' => $isAdjustmentDecrease ? $payableAccount->uuid : $expenseAccount->uuid,
                        'nominal' => $nominal,
                    ],
                ],
                'credit_rows' => [
                    [
                        'chart_account_id' => $isAdjustmentDecrease ? $expenseAccount->uuid : $payableAccount->uuid,
                        'nominal' => $nominal,
                    ],
                ],
            ]);

            return;
        }

        if ($type === 'payable_payment') {
            $cashAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_CASH_KD);
            $payableAccount = $this->chartAccountRepository->findByKdAccount(self::ACCOUNT_PAYABLE_KD);

            if (! $cashAccount || ! $payableAccount) {
                throw ValidationException::withMessages([
                    'journal' => 'Akun kas atau hutang belum tersedia untuk posting jurnal pembayaran hutang.',
                ]);
            }

            $this->journalService->create([
                'tanggal' => $attributes['tanggal'],
                'cabang_id' => $attributes['cabang_id'],
                'jenis_transaksi' => 'payable_payment',
                'keterangan' => $attributes['keterangan'] ?? 'Pembayaran invoice pembelian '.$attributes['reference_no'],
                'created_by' => $attributes['created_by'],
                'debit_rows' => [
                    [
                        'chart_account_id' => $payableAccount->uuid,
                        'nominal' => $attributes['nominal'],
                    ],
                ],
                'credit_rows' => [
                    [
                        'chart_account_id' => $cashAccount->uuid,
                        'nominal' => $attributes['nominal'],
                    ],
                ],
            ]);
        }
    }

    public function isOverdue(PurchaseInvoice $purchaseInvoice, ?CarbonInterface $referenceDate = null): bool
    {
        $today = $referenceDate ?? now();

        return $purchaseInvoice->jatuh_tempo->isBefore($today->startOfDay())
            && (float) $purchaseInvoice->remaining_amount > 0;
    }
}
