<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Payable</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">Payable Payment History</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header eyebrow="Payable Payment" title="Payable Payment History" description="Telusuri histori pembayaran hutang supplier dan dampaknya terhadap saldo outstanding.">
            <x-slot name="actions">
                <x-button :href="route('payable-payments.create')">Payable Payment Entry</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        @if (session('success'))
            <x-alert variant="success" title="Pembayaran berhasil diposting">{{ session('success') }}</x-alert>
        @endif

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Payment Count" :value="$paymentSummary['payment_count']" :meta="'Riwayat pembayaran tercatat'" trend="History" />
            <x-stat-card label="Total Payment" :value="'Rp '.number_format((float) $paymentSummary['total_nominal'], 2, ',', '.')" :meta="'Kas / bank terposting'" trend="Paid" />
            <x-stat-card label="Outstanding Invoices" :value="$outstandingSummary['invoice_count']" :meta="'Open invoices'" trend="Open" />
            <x-stat-card label="Outstanding Balance" :value="'Rp '.number_format((float) $outstandingSummary['remaining_amount'], 2, ',', '.')" :meta="'Sisa hutang aktif'" trend="Payable" />
        </div>

        <form method="GET" action="{{ route('payable-payments.index') }}">
            <x-filter-bar>
                <x-input label="Search" name="search" :value="request('search')" placeholder="Cari referensi, invoice, metode, atau catatan" />
                <x-select label="Supplier" name="supplier_id" placeholder="Semua supplier" :selected="request('supplier_id')" :options="$supplierOptions" />
                <x-select label="Invoice" name="purchase_invoice_id" placeholder="Semua invoice terbuka" :selected="request('purchase_invoice_id')" :options="$invoiceOptions" />
                <x-select label="Payment Method" name="metode_pembayaran" placeholder="Semua metode" :selected="request('metode_pembayaran')" :options="$paymentMethodOptions" />
                <x-input label="Date From" name="tanggal_from" type="date" :value="request('tanggal_from')" />
                <x-input label="Date To" name="tanggal_to" type="date" :value="request('tanggal_to')" />
                <x-slot name="actions">
                    <x-button variant="secondary" :href="route('payable-payments.index')">Reset</x-button>
                    <x-button type="submit">Apply</x-button>
                </x-slot>
            </x-filter-bar>
        </form>

        <x-card title="Payment History Table" description="Daftar pembayaran hutang supplier berdasarkan invoice pembelian.">
            @if ($records->count() > 0)
                <x-table :headers="['Date', 'Supplier', 'Invoice', 'Method', 'Reference No', 'Notes', 'Amount', 'Actions']">
                    @foreach ($records as $payment)
                        <tr>
                            <td class="px-4 py-4 text-slate-600">{{ $payment->tanggal->format('d M Y') }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $payment->purchaseInvoice?->supplier?->name ?? '-' }}</td>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $payment->purchaseInvoice?->invoice_no ?? '-' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ str($payment->metode_pembayaran)->replace('_', ' ')->title() }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $payment->reference_no ?: '-' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $payment->keterangan ?: '-' }}</td>
                            <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $payment->nominal, 2, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($payment->purchaseInvoice)
                                        <x-button variant="ghost" size="sm" :href="route('purchase-invoices.show', $payment->purchaseInvoice->uuid)">Invoice Detail</x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state title="Belum ada pembayaran hutang" description="Posting pembayaran pertama untuk mulai membangun histori pembayaran supplier.">
                    <x-button :href="route('payable-payments.create')">Payable Payment Entry</x-button>
                </x-empty-state>
            @endif
        </x-card>

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
