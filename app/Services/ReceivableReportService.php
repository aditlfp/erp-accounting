<?php

namespace App\Services;

use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ReceivableReportService
{
    public function __construct(
        private readonly ReceivableService $receivableService,
        private readonly SalesInvoiceRepositoryInterface $salesInvoiceRepository,
    ) {}

    public function getCustomerReceivableReport(array $filters = [], int $perPage = 15): array
    {
        return $this->buildReportData($filters, $perPage);
    }

    public function getAgingReceivableReport(array $filters = [], int $perPage = 15): array
    {
        return $this->buildReportData($filters, $perPage);
    }

    private function buildReportData(array $filters, int $perPage): array
    {
        $asOfDate = $this->asOfDate($filters);
        $queryFilters = $this->queryFilters($filters, $asOfDate);
        $allRecords = $this->salesInvoiceRepository->findUnpaid($queryFilters);
        $records = $this->salesInvoiceRepository->getAllPaginated($queryFilters, $perPage);

        $records->setCollection(
            $records->getCollection()->map(fn ($invoice) => $this->decorateInvoice($invoice, $asOfDate)),
        );

        return [
            'records' => $records,
            'summary' => $this->buildSummary($allRecords, $asOfDate),
            'as_of_date' => $asOfDate,
        ];
    }

    private function asOfDate(array $filters): CarbonInterface
    {
        return isset($filters['date']) && filled($filters['date'])
            ? Carbon::parse($filters['date'])->startOfDay()
            : now()->startOfDay();
    }

    private function queryFilters(array $filters, CarbonInterface $asOfDate): array
    {
        return array_filter([
            'status_paid' => 'unpaid_or_partial',
            'tanggal_to' => $asOfDate->toDateString(),
            'cabang_id' => $filters['cabang_id'] ?? null,
            'customer_id' => $filters['customer_id'] ?? null,
        ], fn ($value) => filled($value));
    }

    private function decorateInvoice($invoice, CarbonInterface $asOfDate)
    {
        $ageDays = $this->ageDays($invoice->jatuh_tempo, $asOfDate);
        $status = $this->status($invoice, $asOfDate);

        $invoice->report_age_days = $ageDays;
        $invoice->report_aging_bucket = $this->bucketLabel($this->bucketKey($ageDays));
        $invoice->report_status = $status;
        $invoice->report_status_variant = $this->statusVariant($status);

        return $invoice;
    }

    private function buildSummary(Collection $invoices, CarbonInterface $asOfDate): array
    {
        $summary = [
            'total_outstanding' => 0.0,
            '0_30' => 0.0,
            '31_60' => 0.0,
            '61_90' => 0.0,
            '90_plus' => 0.0,
        ];

        foreach ($invoices as $invoice) {
            $outstanding = round((float) $invoice->remaining_amount, 2);
            $ageDays = $this->ageDays($invoice->jatuh_tempo, $asOfDate);
            $bucket = $this->bucketKey($ageDays);

            $summary['total_outstanding'] += $outstanding;
            $summary[$bucket] += $outstanding;
        }

        return array_map(
            fn ($amount) => round((float) $amount, 2),
            $summary,
        );
    }

    private function ageDays(CarbonInterface $dueDate, CarbonInterface $asOfDate): int
    {
        return max($dueDate->diffInDays($asOfDate, false), 0);
    }

    private function bucketKey(int $ageDays): string
    {
        if ($ageDays <= 30) {
            return '0_30';
        }

        if ($ageDays <= 60) {
            return '31_60';
        }

        if ($ageDays <= 90) {
            return '61_90';
        }

        return '90_plus';
    }

    private function bucketLabel(string $bucket): string
    {
        return match ($bucket) {
            '0_30' => '0-30 days',
            '31_60' => '31-60 days',
            '61_90' => '61-90 days',
            default => '> 90 days',
        };
    }

    private function status($invoice, CarbonInterface $asOfDate): string
    {
        if ((float) $invoice->remaining_amount <= 0) {
            return 'paid';
        }

        if ($this->receivableService->isOverdue($invoice, $asOfDate)) {
            return 'overdue';
        }

        return (string) $invoice->status_paid;
    }

    private function statusVariant(string $status): string
    {
        return match ($status) {
            'paid' => 'success',
            'partial' => 'info',
            'overdue' => 'danger',
            default => 'warning',
        };
    }
}
