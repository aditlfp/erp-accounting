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
        <span class="font-semibold text-slate-600">Sales Invoice</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Receivable"
            title="Sales Invoice"
            description="Kelola invoice penjualan, telusuri status pembayaran, dan buka detail invoice untuk cetak atau ekspor PDF.">
            <x-slot name="actions">
                <x-button :href="route('sales-invoices.create')">Create Sales Invoice</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        @if (session('success'))
            <x-alert variant="success" title="Perubahan disimpan">
                {{ session('success') }}
            </x-alert>
        @endif

        <form method="GET" action="{{ route('sales-invoices.index') }}">
            <x-filter-bar>
                <x-input
                    label="Search"
                    name="search"
                    :value="request('search')"
                    placeholder="Cari invoice, customer, branch, atau catatan" />

                <x-select
                    label="Customer"
                    name="customer_id"
                    placeholder="Semua customer"
                    :selected="request('customer_id')"
                    :options="$customerOptions" />

                <x-select
                    label="Branch"
                    name="cabang_id"
                    placeholder="Semua branch"
                    :selected="request('cabang_id')"
                    :options="$branchOptions" />

                <x-select
                    label="Payment Status"
                    name="status_paid"
                    placeholder="Semua status"
                    :selected="request('status_paid')"
                    :options="$statusOptions" />

                <x-input
                    label="Invoice Date From"
                    name="tanggal_from"
                    type="date"
                    :value="request('tanggal_from')" />

                <x-input
                    label="Invoice Date To"
                    name="tanggal_to"
                    type="date"
                    :value="request('tanggal_to')" />

                <x-input
                    label="Due Date From"
                    name="jatuh_tempo_from"
                    type="date"
                    :value="request('jatuh_tempo_from')" />

                <x-input
                    label="Due Date To"
                    name="jatuh_tempo_to"
                    type="date"
                    :value="request('jatuh_tempo_to')" />

                <x-slot name="actions">
                    <x-button variant="secondary" :href="route('sales-invoices.index')">Reset</x-button>
                    <x-button type="submit">Apply</x-button>
                </x-slot>
            </x-filter-bar>
        </form>

        <x-card title="Sales Invoice List" description="Daftar invoice penjualan terbaru berikut status pembayaran dan sisa tagihan pelanggan.">
            @if ($records->count() > 0)
                <x-table :headers="['Invoice No', 'Customer', 'Branch', 'Invoice Date', 'Due Date', 'Status', 'Total', 'Paid', 'Remaining', 'Actions']">
                    @foreach ($records as $invoice)
                        @php
                            $badgeVariant = match ($invoice->status_paid) {
                                'paid' => 'success',
                                'partial' => 'info',
                                default => 'warning',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $invoice->invoice_no }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $invoice->customer?->name ?? '-' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $invoice->branch?->name ?? '-' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $invoice->tanggal->format('d M Y') }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $invoice->jatuh_tempo->format('d M Y') }}</td>
                            <td class="px-4 py-4">
                                <x-badge :variant="$badgeVariant">{{ strtoupper($invoice->status_paid) }}</x-badge>
                            </td>
                            <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $invoice->total, 2, ',', '.') }}</td>
                            <td class="px-4 py-4 text-slate-600">Rp {{ number_format((float) $invoice->paid_amount, 2, ',', '.') }}</td>
                            <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $invoice->remaining_amount, 2, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-button variant="ghost" size="sm" :href="route('sales-invoices.show', $invoice->uuid)">Detail</x-button>
                                    <x-button variant="ghost" size="sm" :href="route('sales-invoices.edit', $invoice->uuid)">Edit</x-button>
                                    <x-button variant="secondary" size="sm" :href="route('sales-invoices.print', $invoice->uuid)">Print</x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state
                    title="Belum ada sales invoice"
                    description="Buat invoice penjualan pertama untuk mulai memantau piutang pelanggan dan arus kas masuk.">
                    <x-button :href="route('sales-invoices.create')">Create Sales Invoice</x-button>
                </x-empty-state>
            @endif
        </x-card>

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
