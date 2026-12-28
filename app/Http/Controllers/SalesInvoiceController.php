<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesInvoice\SalesInvoiceRequest;
use App\Models\SalesInvoice;
use App\Services\BranchService;
use App\Services\CustomerService;
use App\Services\ReceivableService;
use App\Services\SalesInvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SalesInvoiceController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly CustomerService $customerService,
        private readonly ReceivableService $receivableService,
        private readonly SalesInvoiceService $salesInvoiceService,
    ) {}

    public function index(Request $request): View
    {
        return view('sales-invoices.index', [
            'records' => $this->salesInvoiceService->getAllPaginated($this->filters($request)),
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'customerOptions' => $this->selectOptions($this->customerService->getForSelect()),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(Request $request): View
    {
        $generatedNumber = $this->salesInvoiceService->generateInvoiceNumber(
            $request->string('tanggal')->toString() ?: now()->toDateString(),
        );

        return view('sales-invoices.create', $this->formViewData([
            'title' => 'Create Sales Invoice',
            'description' => 'Susun invoice penjualan, tentukan pelanggan, dan pastikan nilai tagihan tercatat rapi.',
            'formAction' => route('sales-invoices.store'),
            'formMethod' => 'POST',
            'salesInvoice' => null,
            'generatedNumber' => $generatedNumber,
            'invoiceContent' => [
                'note' => old('invoice_note'),
                'item_rows' => old('item_rows', [['item_name' => '', 'description' => '', 'amount' => '']]),
            ],
        ]));
    }

    public function store(SalesInvoiceRequest $request): RedirectResponse
    {
        $salesInvoice = $this->salesInvoiceService->create([
            ...$request->validated(),
            'created_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('sales-invoices.show', $salesInvoice->uuid)
            ->with('success', 'Sales invoice berhasil disimpan.');
    }

    public function show(string $salesInvoice): View
    {
        $record = $this->salesInvoiceService->findByUuid($salesInvoice);
        abort_if(! $record, 404);

        return view('sales-invoices.show', $this->detailViewData($record));
    }

    public function edit(string $salesInvoice): View
    {
        $record = $this->salesInvoiceService->findByUuid($salesInvoice);
        abort_if(! $record, 404);

        return view('sales-invoices.edit', $this->formViewData([
            'title' => 'Edit Sales Invoice',
            'description' => 'Perbarui header invoice dan rincian item tanpa keluar dari alur receivable.',
            'formAction' => route('sales-invoices.update', $record->uuid),
            'formMethod' => 'PUT',
            'salesInvoice' => $record,
            'generatedNumber' => $record->invoice_no,
            'invoiceContent' => [
                'note' => old('invoice_note', $this->salesInvoiceService->parseInvoiceContent($record->keterangan)['note']),
                'item_rows' => old('item_rows', $this->invoiceRows($record)),
            ],
        ]));
    }

    public function update(SalesInvoiceRequest $request, string $salesInvoice): RedirectResponse
    {
        $record = $this->salesInvoiceService->update($salesInvoice, [
            ...$request->validated(),
            'updated_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('sales-invoices.show', $record->uuid)
            ->with('success', 'Sales invoice berhasil diperbarui.');
    }

    public function print(string $salesInvoice): View
    {
        $record = $this->salesInvoiceService->findByUuid($salesInvoice);
        abort_if(! $record, 404);

        return view('sales-invoices.print', $this->detailViewData($record));
    }

    public function exportPdf(string $salesInvoice): Response
    {
        $record = $this->salesInvoiceService->findByUuid($salesInvoice);
        abort_if(! $record, 404);

        $pdf = Pdf::loadView('sales-invoices.pdf', $this->detailViewData($record));

        // Preserve the invoice number in the PDF, sanitise only the download name.
        $filename = preg_replace('/[^A-Za-z0-9._-]+/', '-', $record->invoice_no);
        $filename = trim($filename, '.-') ?: $record->uuid;

        return $pdf->download('sales-invoice-'.$filename.'.pdf');
    }

    private function formViewData(array $data): array
    {
        return [
            ...$data,
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'customerOptions' => $this->selectOptions($this->customerService->getForSelect()),
            'statusOptions' => $this->statusOptions(),
        ];
    }

    private function detailViewData(SalesInvoice $salesInvoice): array
    {
        $invoiceContent = $this->salesInvoiceService->parseInvoiceContent($salesInvoice->keterangan);

        return [
            'salesInvoice' => $salesInvoice,
            'invoiceNote' => $invoiceContent['note'],
            'invoiceRows' => count($invoiceContent['item_rows']) > 0 ? $invoiceContent['item_rows'] : [],
            'paymentStatusVariant' => $this->paymentStatusVariant($salesInvoice->status_paid),
            'isOverdue' => $this->receivableService->isOverdue($salesInvoice),
        ];
    }

    private function invoiceRows(SalesInvoice $salesInvoice): array
    {
        $rows = $this->salesInvoiceService->parseInvoiceContent($salesInvoice->keterangan)['item_rows'];

        return count($rows) > 0
            ? $rows
            : [['item_name' => '', 'description' => '', 'amount' => '']];
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'customer_id' => (string) $request->string('customer_id'),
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
