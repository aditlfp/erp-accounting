<?php

namespace App\Services;

use App\Interfaces\Repositories\JournalRepositoryInterface;
use Carbon\CarbonInterface;

class JournalNumberService
{
    public function __construct(
        private readonly JournalRepositoryInterface $journalRepository,
    ) {}

    public function generateTransactionNumber(?CarbonInterface $date = null): string
    {
        $transactionDate = $date ?? now();
        $prefix = 'JU-'.$transactionDate->format('Ymd').'-';
        $sequence = 1;

        do {
            $transactionNumber = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while ($this->journalRepository->noTransExists($transactionNumber));

        return $transactionNumber;
    }
}
