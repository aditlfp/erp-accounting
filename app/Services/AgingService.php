<?php

namespace App\Services;

use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use App\Models\SalesInvoice;
use Carbon\CarbonInterface;

class AgingService
{
    public function __construct(
        private readonly ReceivableService $receivableService,
        private readonly SalesInvoiceRepositoryInterface $salesInvoiceRepository,
    ) {}

    public function calculateAgingBucket(SalesInvoice $salesInvoice, ?CarbonInterface $referenceDate = null): string
    {
        $today = $referenceDate ?? now();

        if (! $this->receivableService->isOverdue($salesInvoice, $today)) {
            return 'current';
        }

        $daysPastDue = $salesInvoice->jatuh_tempo->diffInDays($today, false);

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

    public function getAgingSummary(array $filters = []): array
    {
        return $this->salesInvoiceRepository->getAgingData($filters);
    }
}
