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
        <a href="{{ route('payable-payments.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">Payable Payment History</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">Payable Payment Entry</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Payable Payment"
            title="Payable Payment Entry"
            description="Posting pembayaran hutang supplier dan langsung perbarui saldo invoice beserta jurnal hutang/kas.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('payable-payments.index')">View History</x-button>
                <x-button variant="secondary" :href="route('purchase-invoices.index')">Purchase Invoice</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Outstanding Invoices" :value="$outstandingSummary['invoice_count']" :meta="'Due soon: '.$outstandingSummary['due_soon_count']" trend="Payable" />
            <x-stat-card label="Outstanding Amount" :value="'Rp '.number_format((float) $outstandingSummary['remaining_amount'], 2, ',', '.')" :meta="'Total invoice: Rp '.number_format((float) $outstandingSummary['total_amount'], 2, ',', '.')" trend="Open" />
            <x-stat-card label="Paid to Date" :value="'Rp '.number_format((float) $outstandingSummary['paid_amount'], 2, ',', '.')" :meta="'Overdue invoices: '.$outstandingSummary['overdue_count']" trend="Settled" />
            <x-stat-card label="Selected Supplier" :value="$selectedSupplierId ? ($supplierOptions[$selectedSupplierId] ?? 'Supplier') : 'All Suppliers'" :meta="'Unpaid list: '.$unpaidInvoices->count().' invoice(s)'" trend="Filter" />
        </div>

        <div
            x-data="payablePaymentForm({
                selectedSupplierId: @js($selectedSupplierId),
                selectedInvoiceId: @js($selectedInvoiceId),
                invoices: @js($invoiceMetaMap),
            })"
            class="grid gap-6 xl:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]"
        >
            <div class="space-y-6">
                <x-card title="Post Payable Payment" description="Pilih supplier dan invoice terbuka, lalu catat detail pembayaran hutang.">
                    <form method="POST" action="{{ route('payable-payments.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label for="supplier_id" class="erp-label">Supplier</label>
                                <select id="supplier_id" name="supplier_id" class="erp-input" x-model="selectedSupplierId" x-on:change="onSupplierChange()">
                                    <option value="">Pilih supplier</option>
                                    @foreach ($supplierOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="purchase_invoice_id" class="erp-label">Invoice</label>
                                <select id="purchase_invoice_id" name="purchase_invoice_id" class="erp-input" x-model="selectedInvoiceId">
                                    <option value="">Pilih invoice belum lunas</option>
                                    <template x-for="invoice in invoiceOptions" :key="invoice.uuid">
                                        <option :value="invoice.uuid" x-text="invoice.invoice_no + ' - ' + invoice.supplier_name + ' (' + currency(invoice.remaining_amount) + ')'"></option>
                                    </template>
                                </select>
                                @error('purchase_invoice_id')
                                    <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                            <div>
                                <x-input label="Payment Date" name="tanggal" type="date" :value="old('tanggal', now()->format('Y-m-d'))" :error="$errors->first('tanggal')" />
                            </div>
                            <div>
                                <x-input
                                    label="Payment Amount"
                                    name="nominal"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    :value="old('nominal')"
                                    placeholder="0.00"
                                    :error="$errors->first('nominal')"
                                    x-bind:max="selectedInvoice ? selectedInvoice.remaining_amount : null" />
                            </div>
                            <div>
                                <x-select label="Payment Method" name="metode_pembayaran" placeholder="Pilih metode" :selected="old('metode_pembayaran')" :options="$paymentMethodOptions" :error="$errors->first('metode_pembayaran')" />
                            </div>
                            <div>
                                <x-input label="Reference No" name="reference_no" :value="old('reference_no')"
                                    placeholder="Nomor referensi transfer / giro"
                                    :error="$errors->first('reference_no')" />
                            </div>
                        </div>

                        <div>
                            <x-textarea label="Notes" name="keterangan" rows="3" :value="old('keterangan')"
                                placeholder="Catatan tambahan untuk pembayaran hutang." :error="$errors->first('keterangan')" />
                        </div>

                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                            <div class="erp-panel-muted px-5 py-4">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Invoice Number</p>
                                <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? selectedInvoice.invoice_no : '-'"></p>
                            </div>
                            <div class="erp-panel-muted px-5 py-4">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Branch</p>
                                <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? selectedInvoice.branch_name : '-'"></p>
                            </div>
                            <div class="erp-panel-muted px-5 py-4">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Due Date</p>
                                <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? selectedInvoice.jatuh_tempo_label : '-'"></p>
                            </div>
                            <div class="erp-panel-muted px-5 py-4">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Remaining Amount</p>
                                <p class="mt-2 text-lg font-black tracking-[-0.03em] text-slate-900" x-text="selectedInvoice ? currency(selectedInvoice.remaining_amount) : currency(0)"></p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200/80 pt-6">
                            <x-button variant="secondary" :href="route('payable-payments.create')">Reset</x-button>
                            <x-button type="submit">Post Payment</x-button>
                        </div>
                    </form>
                </x-card>
            </div>

            <div class="space-y-6">
                <x-card title="Selected Invoice Snapshot" description="Ringkasan invoice yang akan diperbarui setelah pembayaran diposting.">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Supplier</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? selectedInvoice.supplier_name : '-'"></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Status</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? selectedInvoice.status_paid.toUpperCase() : '-'"></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Invoice Total</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? currency(selectedInvoice.total) : currency(0)"></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Paid Amount</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900" x-text="selectedInvoice ? currency(selectedInvoice.paid_amount) : currency(0)"></p>
                        </div>
                    </div>
                </x-card>

                <x-card title="Unpaid Invoice List" description="Daftar invoice belum lunas untuk supplier yang dipilih.">
                    @if ($unpaidInvoices->count() > 0)
                        <x-table :headers="['Invoice No', 'Supplier', 'Invoice Date', 'Due Date', 'Total', 'Remaining', 'Actions']">
                            @foreach ($unpaidInvoices as $invoice)
                                <tr>
                                    <td class="px-4 py-4 font-semibold text-blue-700">{{ $invoice->invoice_no }}</td>
                                    <td class="px-4 py-4 text-slate-700">{{ $invoice->supplier?->name ?? '-' }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $invoice->tanggal->format('d M Y') }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $invoice->jatuh_tempo->format('d M Y') }}</td>
                                    <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $invoice->total, 2, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $invoice->remaining_amount, 2, ',', '.') }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-button variant="ghost" size="sm" :href="route('payable-payments.create', ['supplier_id' => $invoice->supplier_id, 'purchase_invoice_id' => $invoice->uuid])">Pay</x-button>
                                            <x-button variant="secondary" size="sm" :href="route('purchase-invoices.show', $invoice->uuid)">Detail</x-button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                    @else
                        <x-empty-state title="Tidak ada invoice terbuka" description="Semua invoice untuk filter supplier ini sudah lunas atau belum ada invoice yang perlu dibayar."></x-empty-state>
                    @endif
                </x-card>
            </div>
        </div>
    </div>
</x-app-layout>
