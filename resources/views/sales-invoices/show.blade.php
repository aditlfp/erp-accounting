<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Receivable</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <a href="{{ route('sales-invoices.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">Sales Invoice</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $salesInvoice->invoice_no }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Sales Invoice Detail"
            :title="$salesInvoice->invoice_no"
            description="Lihat ringkasan invoice penjualan, rincian item, dan status piutang sebelum dicetak atau diekspor.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('sales-invoices.index')">Back</x-button>
                <x-button variant="secondary" :href="route('sales-invoices.print', $salesInvoice->uuid)">Print Invoice</x-button>
                <x-button variant="secondary" :href="route('sales-invoices.export-pdf', $salesInvoice->uuid)">Export PDF</x-button>
                <x-button :href="route('sales-invoices.edit', $salesInvoice->uuid)">Edit</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @if (session('success'))
            <x-alert variant="success" title="Perubahan disimpan">
                {{ session('success') }}
            </x-alert>
        @endif

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <x-stat-card label="Customer" :value="$salesInvoice->customer?->name ?? '-'" :meta="$salesInvoice->customer?->code ?? '-'" trend="Customer" />
            <x-stat-card label="Branch" :value="$salesInvoice->branch?->name ?? '-'" :meta="$salesInvoice->branch?->code ?? '-'" trend="Branch" />
            <x-stat-card label="Total" :value="'Rp '.number_format((float) $salesInvoice->total, 2, ',', '.')" :meta="$salesInvoice->tanggal->format('d M Y')" trend="Invoice" />
            <x-stat-card label="Paid Amount" :value="'Rp '.number_format((float) $salesInvoice->paid_amount, 2, ',', '.')" :meta="'Status: '.strtoupper($salesInvoice->status_paid)" trend="Payment" />
            <x-stat-card label="Remaining Amount" :value="'Rp '.number_format((float) $salesInvoice->remaining_amount, 2, ',', '.')" :meta="$salesInvoice->jatuh_tempo->format('d M Y')" :trend="$isOverdue ? 'Overdue' : 'Due Date'" />
        </div>

        <x-card title="Invoice Information" description="Ringkasan header invoice penjualan dan status receivable saat ini.">
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Invoice Number</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $salesInvoice->invoice_no }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Payment Status</p>
                    <div class="mt-2">
                        <x-badge :variant="$paymentStatusVariant">{{ strtoupper($salesInvoice->status_paid) }}</x-badge>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Created By</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $salesInvoice->user?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Overdue Status</p>
                    <p class="mt-2 text-sm font-semibold {{ $isOverdue ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ $isOverdue ? 'Overdue' : 'On Schedule' }}
                    </p>
                </div>
                <div class="md:col-span-2 xl:col-span-4">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Invoice Note</p>
                    <p class="mt-2 text-sm text-slate-700">{{ $invoiceNote ?: '-' }}</p>
                </div>
            </div>
        </x-card>

        @include('sales-invoices.partials.item-table', ['salesInvoice' => $salesInvoice, 'invoiceRows' => $invoiceRows])

        <x-card title="Payment Summary" description="Ringkasan pembayaran invoice dan aktivitas pelunasan yang telah tercatat.">
            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total Paid</p>
                    <p class="mt-2 text-lg font-black text-slate-900">Rp {{ number_format((float) $salesInvoice->paid_amount, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Remaining</p>
                    <p class="mt-2 text-lg font-black text-slate-900">Rp {{ number_format((float) $salesInvoice->remaining_amount, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Payment Count</p>
                    <p class="mt-2 text-lg font-black text-slate-900">{{ $salesInvoice->receivablePayments->count() }} payment(s)</p>
                </div>
            </div>

            <div class="mt-6">
                @if ($salesInvoice->receivablePayments->count() > 0)
                    <x-table :headers="['Date', 'Method', 'Reference', 'Description', 'Amount']">
                        @foreach ($salesInvoice->receivablePayments as $payment)
                            <tr>
                                <td class="px-4 py-4 text-slate-600">{{ $payment->tanggal->format('d M Y') }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $payment->metode_pembayaran ?: '-' }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $payment->reference_no ?: '-' }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $payment->keterangan ?: '-' }}</td>
                                <td class="px-4 py-4 text-right font-semibold text-slate-900">Rp {{ number_format((float) $payment->nominal, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <x-empty-state
                        title="Belum ada pembayaran"
                        description="Invoice ini belum memiliki pembayaran piutang yang tercatat.">
                    </x-empty-state>
                @endif
            </div>
        </x-card>
    </div>
</x-app-layout>
