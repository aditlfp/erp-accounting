<?php

namespace App\Http\Controllers;

use App\Services\JournalService;
use App\Services\PayablePaymentService;
use App\Services\PurchaseInvoiceService;
use App\Services\ReceivablePaymentService;
use App\Services\SalesInvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkspaceSearchController extends Controller
{
    public function __invoke(Request $request, JournalService $journals, SalesInvoiceService $sales,
        PurchaseInvoiceService $purchases, ReceivablePaymentService $receipts,
        PayablePaymentService $payments): JsonResponse
    {
        $query = $request->validate(['q' => ['required', 'string', 'min:2', 'max:80'], 'page' => 'prohibited'])['q'];
        $filters = ['search' => $query];
        $results = [];

        // Reuse the same search filters and visibility as the transaction lists.
        foreach ([
            [$journals, 'general_journal', 'journals', 'no_trans', 'keterangan'],
            [$sales, 'sales_invoice', 'sales-invoices', 'invoice_no', 'customer.name'],
            [$purchases, 'purchase_invoice', 'purchase-invoices', 'invoice_no', 'supplier.name'],
            [$receipts, 'receivable_payment', 'receivable-payments', 'reference_no', 'salesInvoice.invoice_no'],
            [$payments, 'payable_payment', 'payable-payments', 'reference_no', 'purchaseInvoice.invoice_no'],
        ] as [$service, $label, $route, $number, $context]) {
            $records = $service->getAllPaginated($filters, 4);
            $list = route($route.'.index', $filters);
            foreach ($records as $record) {
                $detail = data_get($record, $context);
                $payment = $number === 'reference_no';
                $results[] = [
                    'title' => $record->$number ?: ($detail ?: $record->metode_pembayaran),
                    'subtitle' => implode(' · ', array_filter([
                        __('ui.nav.'.$label), $record->tanggal->format('d/m/Y'),
                        $record->$number ? str($detail)->limit(60)->toString() : null,
                    ])),
                    'url' => $payment ? route($route.'.index', ['search' => $record->$number ?: ($detail ?: $query)])
                        : route($route.'.show', $record->uuid),
                ];
            }
            if ($records->hasMorePages()) {
                $results[] = ['title' => __('ui.nav.'.$label),
                    'subtitle' => app()->isLocale('id') ? 'Lihat semua hasil' : 'View all results', 'url' => $list];
            }
        }

        return response()->json($results)->header('Cache-Control', 'private, no-store');
    }
}
