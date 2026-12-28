<?php

namespace App\Services;

use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Interfaces\Repositories\JournalDetailRepositoryInterface;
use App\Interfaces\Repositories\JournalRepositoryInterface;
use App\Models\Journal;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalService
{
    public function __construct(
        private readonly AccountBalanceService $accountBalanceService,
        private readonly ChartAccountRepositoryInterface $chartAccountRepository,
        private readonly JournalDetailRepositoryInterface $journalDetailRepository,
        private readonly JournalNumberService $journalNumberService,
        private readonly JournalRepositoryInterface $journalRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->journalRepository->getJournalList($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?Journal
    {
        return $this->journalRepository->getJournalDetail($uuid);
    }

    public function create(array $attributes): Journal
    {
        $payload = $this->preparePayload($attributes);

        return DB::transaction(function () use ($payload): Journal {
            $journal = $this->journalRepository->create($payload['journal']);
            $this->journalDetailRepository->createMany(
                $this->mapDetailPayload($journal->uuid, $payload['details']),
            );

            return $this->findOrFail($journal->uuid);
        });
    }

    public function update(string $uuid, array $attributes): Journal
    {
        $journal = $this->findOrFail($uuid);
        $payload = $this->preparePayload($attributes, $journal);

        return DB::transaction(function () use ($journal, $payload): Journal {
            $this->journalRepository->update($journal, $payload['journal']);
            $this->journalDetailRepository->deleteByJournalUuid($journal->uuid);
            $this->journalDetailRepository->createMany(
                $this->mapDetailPayload($journal->uuid, $payload['details']),
            );

            return $this->findOrFail($journal->uuid);
        });
    }

    public function calculateJournalTotals(array $debitRows = [], array $creditRows = []): array
    {
        $totalDebit = round($this->sumRows($debitRows), 2);
        $totalCredit = round($this->sumRows($creditRows), 2);

        return [
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'balance_status' => $this->accountBalanceService->determineBalanceStatus($totalDebit, $totalCredit),
        ];
    }

    public function calculateAccountBalance(string $chartAccountUuid): array
    {
        return $this->accountBalanceService->calculateAccountBalance($chartAccountUuid);
    }

    public function generateTransactionNumber(?string $date = null): string
    {
        return $this->journalNumberService->generateTransactionNumber(
            $date ? Carbon::parse($date) : null,
        );
    }

    public function determineBalanceStatus(float $totalDebit, float $totalCredit): array
    {
        return $this->accountBalanceService->determineBalanceStatus($totalDebit, $totalCredit);
    }

    private function preparePayload(array $attributes, ?Journal $journal = null): array
    {
        $debitRows = $this->sanitizeRows($attributes['debit_rows'] ?? [], 'debit');
        $creditRows = $this->sanitizeRows($attributes['credit_rows'] ?? [], 'kredit');

        $this->ensureRowsArePresent($debitRows, $creditRows);
        $this->ensureAccountsExist([...$debitRows, ...$creditRows]);

        $totals = $this->calculateJournalTotals($debitRows, $creditRows);
        $this->ensureBalanced($totals['total_debit'], $totals['total_credit']);

        $journalAttributes = [
            'no_trans' => $attributes['no_trans'] ?: $this->generateTransactionNumber($attributes['tanggal']),
            'tanggal' => $attributes['tanggal'],
            'cabang_id' => $attributes['cabang_id'],
            'jenis_transaksi' => $attributes['jenis_transaksi'],
            'keterangan' => $attributes['keterangan'] ?? null,
            'created_by' => $journal?->created_by ?? $attributes['created_by'],
        ];

        if (
            $journal === null
            && $this->journalRepository->noTransExists($journalAttributes['no_trans'])
        ) {
            throw ValidationException::withMessages([
                'no_trans' => 'Nomor transaksi sudah digunakan.',
            ]);
        }

        if (
            $journal !== null
            && $journalAttributes['no_trans'] !== $journal->no_trans
            && $this->journalRepository->noTransExists($journalAttributes['no_trans'], $journal->uuid)
        ) {
            throw ValidationException::withMessages([
                'no_trans' => 'Nomor transaksi sudah digunakan.',
            ]);
        }

        return [
            'journal' => $journalAttributes,
            'details' => [...$debitRows, ...$creditRows],
        ];
    }

    private function sanitizeRows(array $rows, string $position): array
    {
        return collect($rows)
            ->map(function (array $row) use ($position): array {
                return [
                    'chart_account_id' => (string) ($row['chart_account_id'] ?? ''),
                    'posisi' => $position,
                    'nominal' => (float) ($row['nominal'] ?? 0),
                ];
            })
            ->filter(fn (array $row): bool => filled($row['chart_account_id']) || $row['nominal'] > 0)
            ->values()
            ->all();
    }

    private function ensureRowsArePresent(array $debitRows, array $creditRows): void
    {
        if (count($debitRows) < 1 || count($creditRows) < 1) {
            throw ValidationException::withMessages([
                'details' => 'Jurnal minimal harus memiliki 1 baris debit dan 1 baris kredit.',
            ]);
        }

        foreach ([...$debitRows, ...$creditRows] as $index => $row) {
            if (! filled($row['chart_account_id'])) {
                throw ValidationException::withMessages([
                    'details' => 'Setiap baris jurnal harus memiliki akun.',
                ]);
            }

            if ($row['nominal'] <= 0) {
                throw ValidationException::withMessages([
                    'details' => 'Nominal jurnal harus lebih besar dari 0 pada semua baris.',
                ]);
            }
        }
    }

    private function ensureAccountsExist(array $rows): void
    {
        foreach ($rows as $row) {
            if (! $this->chartAccountRepository->findByUuid($row['chart_account_id'])) {
                throw ValidationException::withMessages([
                    'details' => 'Akun pada detail jurnal tidak valid.',
                ]);
            }
        }
    }

    private function ensureBalanced(float $totalDebit, float $totalCredit): void
    {
        if (abs($totalDebit - $totalCredit) < 0.01) {
            return;
        }

        throw ValidationException::withMessages([
            'details' => 'Jurnal tidak seimbang. Total debit harus sama dengan total kredit.',
        ]);
    }

    private function mapDetailPayload(string $journalUuid, array $details): array
    {
        return collect($details)
            ->map(fn (array $detail): array => [
                'journal_id' => $journalUuid,
                'chart_account_id' => $detail['chart_account_id'],
                'posisi' => $detail['posisi'],
                'nominal' => $detail['nominal'],
            ])
            ->all();
    }

    private function sumRows(array $rows): float
    {
        return (float) collect($rows)->sum(fn (array $row): float => (float) ($row['nominal'] ?? 0));
    }

    private function findOrFail(string $uuid): Journal
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Journal not found.');
    }
}
