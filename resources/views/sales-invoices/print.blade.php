<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Print {{ $salesInvoice->invoice_no }}</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-white text-slate-900">
        <div class="mx-auto max-w-4xl px-6 py-8">
            <div class="flex items-start justify-between border-b border-slate-200 pb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-slate-400">ERP Accounting</p>
                    <h1 class="mt-2 text-3xl font-black tracking-[-0.03em] text-slate-900">Sales Invoice</h1>
                    <p class="mt-2 text-sm text-slate-500">Dokumen cetak invoice penjualan.</p>
                </div>
                <div class="text-right text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">{{ $salesInvoice->invoice_no }}</p>
                    <p>{{ $salesInvoice->tanggal->format('d M Y') }}</p>
                    <p>{{ $salesInvoice->branch?->name ?? '-' }}</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Customer</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $salesInvoice->customer?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Due Date</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $salesInvoice->jatuh_tempo->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Payment Status</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ strtoupper($salesInvoice->status_paid) }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Remaining Amount</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">Rp {{ number_format((float) $salesInvoice->remaining_amount, 2, ',', '.') }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Invoice Note</p>
                    <p class="mt-2 text-sm text-slate-700">{{ $invoiceNote ?: '-' }}</p>
                </div>
            </div>

            <div class="mt-8">
                @include('sales-invoices.partials.item-table', ['salesInvoice' => $salesInvoice, 'invoiceRows' => $invoiceRows])
            </div>
        </div>

        <script>
            window.addEventListener('load', () => window.print());
        </script>
    </body>
</html>
