<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseInvoice\PurchaseInvoiceRequest;
use App\Services\BranchService;
use App\Services\PayableService;
use App\Services\PurchaseInvoiceService;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseInvoiceController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly PayableService $payableService,
        private readonly PurchaseInvoiceService $purchaseInvoiceService,
        private readonly SupplierService $supplierService,
    ) {}

    public function index(Request $request): View
    {
        return view('purchase-invoices.index', [
            'records' => $this->purchaseInvoiceService->getAllPaginated($this->filters($request)),
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'supplierOptions' => $this->selectOptions($this->supplierService->getForSelect()),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(Request $request): View
    {
        $generatedNumber = $this->purchaseInvoiceService->generateInvoiceNumber(
            $request->string('tanggal')->toString() ?: now()->toDateString(),
        );

        return view('purchase-invoices.create', $this->formViewData([
            'title' => 'Create Purchase Invoice',
            'description' => 'Catat invoice pembelian supplier untuk membentuk saldo hutang usaha.',
            'formAction' => route('purchase-invoices.store'),
            'formMethod' => 'POST',
            'purchaseInvoice' => null,
            'generatedNumber' => $generatedNumber,
        ]));
    }

    public function store(PurchaseInvoiceRequest $request): RedirectResponse
    {
        $purchaseInvoice = $this->purchaseInvoiceService->create([
            ...$request->validated(),
            'created_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('purchase-invoices.show', $purchaseInvoice->uuid)
            ->with('success', 'Purchase invoice berhasil disimpan.');
    }

    public function show(string $purchaseInvoice): View
    {
        $record = $this->purchaseInvoiceService->findByUuid($purchaseInvoice);
        abort_if(! $record, 404);

        return view('purchase-invoices.show', $this->detailViewData($record));
    }

    public function edit(string $purchaseInvoice): View
    {
        $record = $this->purchaseInvoiceService->findByUuid($purchaseInvoice);
        abort_if(! $record, 404);

        return view('purchase-invoices.edit', $this->formViewData([
            'title' => 'Edit Purchase Invoice',
            'description' => 'Perbarui invoice pembelian tanpa keluar dari alur hutang usaha.',
            'formAction' => route('purchase-invoices.update', $record->uuid),
            'formMethod' => 'PUT',
            'purchaseInvoice' => $record,
            'generatedNumber' => $record->invoice_no,
        ]));
    }

    public function update(PurchaseInvoiceRequest $request, string $purchaseInvoice): RedirectResponse
    {
        $record = $this->purchaseInvoiceService->update($purchaseInvoice, [
            ...$request->validated(),
            'updated_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('purchase-invoices.show', $record->uuid)
            ->with('success', 'Purchase invoice berhasil diperbarui.');
    }

    private function formViewData(array $data): array
    {
        return [
            ...$data,
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'supplierOptions' => $this->selectOptions($this->supplierService->getForSelect()),
            'statusOptions' => $this->statusOptions(),
        ];
    }

    private function detailViewData($purchaseInvoice): array
    {
        return [
            'purchaseInvoice' => $purchaseInvoice,
            'paymentStatusVariant' => $this->paymentStatusVariant($purchaseInvoice->status_paid),
            'isOverdue' => $this->payableService->isOverdue($purchaseInvoice),
        ];
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'supplier_id' => (string) $request->string('supplier_id'),
            'cabang_id' => (string) $request->string('cabang_id'),
            'status_paid' => (string) $request->string('status_paid'),
            'tanggal_from' => (string) $request->string('tanggal_from'),
            'tanggal_to' => (string) $request->string('tanggal_to'),
            'jatuh_tempo_from' => (string) $request->string('jatuh_tempo_from'),
            'jatuh_tempo_to' => (string) $request->string('jatuh_tempo_to'),
        ], fn ($value) => $value !== '');
    }

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }

    private function statusOptions(): array
    {
        return [
            'unpaid' => 'Unpaid',
            'partial' => 'Partial',
            'paid' => 'Paid',
        ];
    }

    private function paymentStatusVariant(string $status): string
    {
        return match ($status) {
            'paid' => 'success',
            'partial' => 'info',
            default => 'warning',
        };
    }
}
