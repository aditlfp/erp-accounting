<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayablePayment\PayablePaymentRequest;
use App\Services\PayablePaymentService;
use App\Services\PayableService;
use App\Services\PurchaseInvoiceService;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayablePaymentController extends Controller
{
    public function __construct(
        private readonly PayablePaymentService $payablePaymentService,
        private readonly PayableService $payableService,
        private readonly PurchaseInvoiceService $purchaseInvoiceService,
        private readonly SupplierService $supplierService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('payable-payments.index', [
            'records' => $this->payablePaymentService->getAllPaginated($filters),
            'supplierOptions' => $this->selectOptions($this->supplierService->getForSelect()),
            'invoiceOptions' => $this->invoiceOptions(
                $this->purchaseInvoiceService->findUnpaid(array_filter([
                    'supplier_id' => $request->string('supplier_id')->toString(),
                ], fn ($value) => $value !== '')),
            ),
            'paymentMethodOptions' => $this->paymentMethodOptions(),
            'paymentSummary' => $this->payablePaymentService->getPaymentSummary($filters),
            'outstandingSummary' => $this->purchaseInvoiceService->getOutstandingSummary(array_filter([
                'supplier_id' => $request->string('supplier_id')->toString(),
            ], fn ($value) => $value !== '')),
        ]);
    }

    public function create(Request $request): View
    {
        $selectedSupplierId = old('supplier_id', $request->string('supplier_id')->toString());
        $selectedInvoiceId = old('purchase_invoice_id', $request->string('purchase_invoice_id')->toString());
        $invoiceFilters = array_filter([
            'supplier_id' => $selectedSupplierId,
        ], fn ($value) => $value !== '');

        $unpaidInvoices = $this->purchaseInvoiceService->findUnpaid($invoiceFilters);
        $selectedInvoice = $selectedInvoiceId !== ''
            ? $unpaidInvoices->firstWhere('uuid', $selectedInvoiceId) ?? $this->purchaseInvoiceService->findByUuid($selectedInvoiceId)
            : null;

        return view('payable-payments.create', [
            'supplierOptions' => $this->selectOptions($this->supplierService->getForSelect()),
            'paymentMethodOptions' => $this->paymentMethodOptions(),
            'invoiceOptions' => $this->invoiceOptions($unpaidInvoices),
            'unpaidInvoices' => $unpaidInvoices,
            'outstandingSummary' => $this->buildOutstandingSummary($unpaidInvoices, $invoiceFilters),
            'selectedSupplierId' => $selectedSupplierId,
            'selectedInvoiceId' => $selectedInvoiceId,
            'selectedInvoiceData' => $selectedInvoice ? $this->invoiceMeta($selectedInvoice) : null,
            'invoiceMetaMap' => $unpaidInvoices->mapWithKeys(fn ($invoice) => [
                $invoice->uuid => $this->invoiceMeta($invoice),
            ])->all(),
        ]);
    }

    public function store(PayablePaymentRequest $request): RedirectResponse
    {
        $payment = $this->payablePaymentService->create([
            ...$request->validated(),
            'created_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('payable-payments.index', [
                'supplier_id' => $payment->purchaseInvoice?->supplier_id,
            ])
            ->with('success', 'Pembayaran hutang berhasil diposting dan jurnal hutang/kas sudah dibuat.');
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'supplier_id' => (string) $request->string('supplier_id'),
            'purchase_invoice_id' => (string) $request->string('purchase_invoice_id'),
            'metode_pembayaran' => (string) $request->string('metode_pembayaran'),
            'tanggal_from' => (string) $request->string('tanggal_from'),
            'tanggal_to' => (string) $request->string('tanggal_to'),
        ], fn ($value) => $value !== '');
    }

    private function paymentMethodOptions(): array
    {
        return [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'giro' => 'Giro',
            'qris' => 'QRIS',
            'other' => 'Other',
        ];
    }

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }

    private function invoiceOptions($invoices): array
    {
        return collect($invoices)->mapWithKeys(fn ($invoice) => [
            $invoice->uuid => "{$invoice->invoice_no} - {$invoice->supplier?->name} (Sisa Rp ".number_format((float) $invoice->remaining_amount, 2, ',', '.').')',
        ])->all();
    }

    private function buildOutstandingSummary($unpaidInvoices, array $invoiceFilters): array
    {
        $baseSummary = $this->purchaseInvoiceService->getOutstandingSummary($invoiceFilters);
        $overdueCount = $unpaidInvoices->filter(fn ($invoice) => $this->payableService->isOverdue($invoice))->count();
        $dueSoonCount = $unpaidInvoices->filter(function ($invoice): bool {
            return ! $this->payableService->isOverdue($invoice)
                && $invoice->jatuh_tempo->between(now()->startOfDay(), now()->copy()->addDays(7)->endOfDay());
        })->count();

        return [
            ...$baseSummary,
            'overdue_count' => $overdueCount,
            'due_soon_count' => $dueSoonCount,
        ];
    }

    private function invoiceMeta($invoice): array
    {
        return [
            'uuid' => $invoice->uuid,
            'invoice_no' => $invoice->invoice_no,
            'supplier_id' => $invoice->supplier_id,
            'supplier_name' => $invoice->supplier?->name ?? '-',
            'branch_name' => $invoice->branch?->name ?? '-',
            'tanggal' => $invoice->tanggal?->format('Y-m-d'),
            'tanggal_label' => $invoice->tanggal?->format('d M Y'),
            'jatuh_tempo' => $invoice->jatuh_tempo?->format('Y-m-d'),
            'jatuh_tempo_label' => $invoice->jatuh_tempo?->format('d M Y'),
            'total' => round((float) $invoice->total, 2),
            'paid_amount' => round((float) $invoice->paid_amount, 2),
            'remaining_amount' => round((float) $invoice->remaining_amount, 2),
            'status_paid' => $invoice->status_paid,
        ];
    }
}
