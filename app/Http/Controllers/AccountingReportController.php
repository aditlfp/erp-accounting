<?php

namespace App\Http\Controllers;

use App\Services\BranchService;
use App\Services\ChartAccountService;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AccountingReportController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly ChartAccountService $chartAccountService,
        private readonly ReportService $reportService,
    ) {}

    public function openingBalance(Request $request): View
    {
        return $this->reportView('opening-balance', $request);
    }

    public function endingBalance(Request $request): View
    {
        return $this->reportView('ending-balance', $request);
    }

    public function generalLedger(Request $request): View
    {
        return $this->reportView('general-ledger', $request);
    }

    public function cashFlow(Request $request): View
    {
        return $this->reportView('cash-flow', $request);
    }

    public function profitAndLoss(Request $request): View
    {
        return $this->reportView('profit-and-loss', $request);
    }

    public function balanceSheet(Request $request): View
    {
        return $this->reportView('balance-sheet', $request);
    }

    public function consolidatedBalanceSheet(Request $request): View
    {
        return $this->reportView('consolidated-balance-sheet', $request);
    }

    public function consolidatedProfitAndLoss(Request $request): View
    {
        return $this->reportView('consolidated-profit-and-loss', $request);
    }

    public function print(Request $request, string $report): View
    {
        $this->ensureAllowedReport($report);

        return view('reports.accounting.print', $this->reportViewData($report, $request));
    }

    public function exportPdf(Request $request, string $report): Response
    {
        $this->ensureAllowedReport($report);
        $data = $this->reportViewData($report, $request);
        $pdf = Pdf::loadView('reports.accounting.pdf', $data);

        return $pdf->download("{$report}-report.pdf");
    }

    private function reportView(string $reportKey, Request $request): View
    {
        return view('reports.accounting.show', $this->reportViewData($reportKey, $request));
    }

    private function reportViewData(string $reportKey, Request $request): array
    {
        $filters = $this->filters($request);
        $report = $this->reportService->getReport($reportKey, $filters);

        return [
            ...$report,
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'chartAccountOptions' => $this->selectOptions($this->chartAccountService->getForSelect()),
        ];
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'period' => (string) $request->string('period'),
            'date_from' => (string) $request->string('date_from'),
            'date_to' => (string) $request->string('date_to'),
            'cabang_id' => (string) $request->string('cabang_id'),
            'chart_account_id' => (string) $request->string('chart_account_id'),
        ], fn ($value) => $value !== '');
    }

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }

    private function ensureAllowedReport(string $report): void
    {
        abort_unless(in_array($report, ReportService::REPORT_KEYS, true), 404);
    }
}
