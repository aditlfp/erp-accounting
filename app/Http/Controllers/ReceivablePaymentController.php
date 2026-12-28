<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReceivablePayment\ReceivablePaymentRequest;
use App\Services\CustomerService;
use App\Services\ReceivablePaymentService;
use App\Services\ReceivableService;
use App\Services\SalesInvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReceivablePaymentController extends Controller
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly ReceivablePaymentService $receivablePaymentService,
        private readonly ReceivableService $receivableService,
        private readonly SalesInvoiceService $salesInvoiceService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('receivable-payments.index', [
            'records' => $this->receivablePaymentService->getAllPaginated($filters),
            'customerOptions' => $this->selectOptions($this->customerService->getForSelect()),
            'invoiceOptions' => $this->invoiceOptions(
                $this->salesInvoiceService->findUnpaid(array_filter([
                    'customer_id' => $request->string('customer_id')->toString(),
                ], fn ($value) => $value !== '')),
            ),
            'paymentMethodOptions' => $this->paymentMethodOptions(),
            'paymentSummary' => $this->receivablePaymentService->getPaymentSummary($filters),
            'outstandingSummary' => $this->salesInvoiceService->getOutstandingSummary(array_filter([
                'customer_id' => $request->string('customer_id')->toString(),
            ], fn ($value) => $value !== '')),
        ]);
    }

    public function create(Request $request): View
    {
        $selectedCustomerId = old('customer_id', $request->string('customer_id')->toString());
        $selectedInvoiceId = old('sales_invoice_id', $request->string('sales_invoice_id')->toString());
        $invoiceFilters = array_filter([
            'customer_id' => $selectedCustomerId,
        ], fn ($value) => $value !== '');

        $unpaidInvoices = $this->salesInvoiceService->findUnpaid($invoiceFilters);
        $selectedInvoice = $selectedInvoiceId !== ''
            ? $unpaidInvoices->firstWhere('uuid', $selectedInvoiceId) ?? $this->salesInvoiceService->findByUuid($selectedInvoiceId)
            : null;

        return view('receivable-payments.create', [
            'customerOptions' => $this->selectOptions($this->customerService->getForSelect()),
            'paymentMethodOptions' => $this->paymentMethodOptions(),
            'invoiceOptions' => $this->invoiceOptions($unpaidInvoices),
            'unpaidInvoices' => $unpaidInvoices,
            'outstandingSummary' => $this->buildOutstandingSummary($unpaidInvoices, $invoiceFilters),
            'selectedCustomerId' => $selectedCustomerId,
            'selectedInvoiceId' => $selectedInvoiceId,
            'selectedInvoiceData' => $selectedInvoice ? $this->invoiceMeta($selectedInvoice) : null,
            'invoiceMetaMap' => $unpaidInvoices->mapWithKeys(fn ($invoice) => [
                $invoice->uuid => $this->invoiceMeta($invoice),
            ])->all(),
        ]);
    }

    public function store(ReceivablePaymentRequest $request): RedirectResponse
    {
        $payment = $this->receivablePaymentService->create([
            ...$request->validated(),
            'created_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('receivable-payments.index', [
                'customer_id' => $payment->salesInvoice?->customer_id,
            ])
            ->with('success', 'Pembayaran piutang berhasil diposting dan jurnal kas/piutang sudah dibuat.');
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'customer_id' => (string) $request->string('customer_id'),
            'sales_invoice_id' => (string) $request->string('sales_invoice_id'),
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
            $invoice->uuid => "{$invoice->invoice_no} - {$invoice->customer?->name} (Sisa Rp ".number_format((float) $invoice->remaining_amount, 2, ',', '.').')',
        ])->all();
    }

    private function buildOutstandingSummary($unpaidInvoices, array $invoiceFilters): array
    {
        $baseSummary = $this->salesInvoiceService->getOutstandingSummary($invoiceFilters);
        $overdueCount = $unpaidInvoices->filter(fn ($invoice) => $this->receivableService->isOverdue($invoice))->count();
        $dueSoonCount = $unpaidInvoices->filter(function ($invoice): bool {
            return ! $this->receivableService->isOverdue($invoice)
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
            'customer_id' => $invoice->customer_id,
            'customer_name' => $invoice->customer?->name ?? '-',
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
