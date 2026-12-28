<?php

namespace App\Http\Controllers;

use App\Services\BranchService;
use App\Services\PayableReportService;
use App\Services\SupplierService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayableReportController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly PayableReportService $payableReportService,
        private readonly SupplierService $supplierService,
    ) {}

    public function supplier(Request $request): View
    {
        $report = $this->payableReportService->getSupplierPayableReport($this->filters($request));

        return view('reports.payables.supplier', [
            'records' => $report['records'],
            'summary' => $report['summary'],
            'asOfDate' => $report['as_of_date'],
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'supplierOptions' => $this->selectOptions($this->supplierService->getForSelect()),
        ]);
    }

    public function aging(Request $request): View
    {
        $report = $this->payableReportService->getAgingPayableReport($this->filters($request));

        return view('reports.payables.aging', [
            'records' => $report['records'],
            'summary' => $report['summary'],
            'asOfDate' => $report['as_of_date'],
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'supplierOptions' => $this->selectOptions($this->supplierService->getForSelect()),
        ]);
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'date' => (string) $request->string('date'),
            'cabang_id' => (string) $request->string('cabang_id'),
            'supplier_id' => (string) $request->string('supplier_id'),
        ], fn ($value) => $value !== '');
    }

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }
}
