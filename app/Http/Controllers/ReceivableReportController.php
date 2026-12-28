<?php

namespace App\Http\Controllers;

use App\Services\BranchService;
use App\Services\CustomerService;
use App\Services\ReceivableReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReceivableReportController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly CustomerService $customerService,
        private readonly ReceivableReportService $receivableReportService,
    ) {}

    public function customer(Request $request): View
    {
        $report = $this->receivableReportService->getCustomerReceivableReport($this->filters($request));

        return view('reports.receivables.customer', [
            'records' => $report['records'],
            'summary' => $report['summary'],
            'asOfDate' => $report['as_of_date'],
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'customerOptions' => $this->selectOptions($this->customerService->getForSelect()),
        ]);
    }

    public function aging(Request $request): View
    {
        $report = $this->receivableReportService->getAgingReceivableReport($this->filters($request));

        return view('reports.receivables.aging', [
            'records' => $report['records'],
            'summary' => $report['summary'],
            'asOfDate' => $report['as_of_date'],
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'customerOptions' => $this->selectOptions($this->customerService->getForSelect()),
        ]);
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'date' => (string) $request->string('date'),
            'cabang_id' => (string) $request->string('cabang_id'),
            'customer_id' => (string) $request->string('customer_id'),
        ], fn ($value) => $value !== '');
    }

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }
}
