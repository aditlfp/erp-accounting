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
        <span class="font-semibold text-slate-600">{{ $title }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Sales Invoice"
            :title="$title"
            :description="$description">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('sales-invoices.index')">Back to List</x-button>
                @if ($salesInvoice)
                    <x-button variant="secondary" :href="route('sales-invoices.print', $salesInvoice->uuid)">Print Invoice</x-button>
                    <x-button variant="secondary" :href="route('sales-invoices.export-pdf', $salesInvoice->uuid)">Export PDF</x-button>
                @else
                    <x-button variant="secondary" type="button" disabled>Print Invoice</x-button>
                    <x-button variant="secondary" type="button" disabled>Export PDF</x-button>
                @endif
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        <div
            x-data="salesInvoiceForm({
                initialRows: @js($invoiceContent['item_rows']),
                initialPaidAmount: @js((float) ($salesInvoice?->paid_amount ?? 0)),
            })"
            class="space-y-6"
        >
            <x-card title="Sales Invoice Form" description="Lengkapi header invoice dan susun rincian item hingga total tagihan siap dikirim ke pelanggan.">
                <form method="POST" action="{{ $formAction }}" x-ref="form" class="space-y-8">
                    @csrf
                    @if ($formMethod !== 'POST')
                        @method($formMethod)
                    @endif

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-5">
                        <div>
                            <x-input
                                label="Invoice Number"
                                name="invoice_no"
                                :value="old('invoice_no', $generatedNumber)"
                                readonly
                                :error="$errors->first('invoice_no')" />
                        </div>
                        <div>
                            <x-select
                                label="Customer"
                                name="customer_id"
                                placeholder="Pilih customer"
                                :selected="old('customer_id', $salesInvoice?->customer_id)"
                                :options="$customerOptions"
                                :error="$errors->first('customer_id')" />
                        </div>
                        <div>
                            @if ($salesInvoice)
                                <x-input
                                    label="Branch"
                                    :value="$salesInvoice->branch?->name ?? '-'"
                                    readonly
                                    :error="$errors->first('cabang_id')" />
                                <input type="hidden" name="cabang_id" value="{{ old('cabang_id', $salesInvoice->cabang_id) }}">
                            @else
                                <x-select
                                    label="Branch"
                                    name="cabang_id"
                                    placeholder="Pilih branch"
                                    :selected="old('cabang_id', $salesInvoice?->cabang_id)"
                                    :options="$branchOptions"
                                    :error="$errors->first('cabang_id')" />
                            @endif
                        </div>
                        <div>
                            <x-input
                                label="Invoice Date"
                                name="tanggal"
                                type="date"
                                :value="old('tanggal', $salesInvoice?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d'))"
                                :readonly="$salesInvoice !== null"
                                :error="$errors->first('tanggal')" />
                        </div>
                        <div>
                            <x-input
                                label="Due Date"
                                name="jatuh_tempo"
                                type="date"
                                :value="old('jatuh_tempo', $salesInvoice?->jatuh_tempo?->format('Y-m-d') ?? now()->addDays(14)->format('Y-m-d'))"
                                :error="$errors->first('jatuh_tempo')" />
                        </div>
                    </div>

                    <div>
                        <x-textarea
                            label="Invoice Note"
                            name="invoice_note"
                            rows="3"
                            :value="$invoiceContent['note']"
                            placeholder="Catatan tambahan untuk invoice atau keterangan penagihan."
                            :error="$errors->first('invoice_note')" />
                    </div>

                    <x-card padding="sm" title="Item / Description Rows" description="Tambahkan satu atau lebih baris item untuk membentuk subtotal dan total invoice.">
                        <div class="space-y-4">
                            @if ($errors->has('item_rows'))
                                <p class="text-sm font-medium text-red-600">{{ $errors->first('item_rows') }}</p>
                            @endif

                            <template x-for="(row, index) in itemRows" :key="index">
                                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4">
                                    <div class="grid gap-4 lg:grid-cols-[1.1fr_1.6fr_0.8fr_auto]">
                                        <div>
                                            <label class="erp-label">Item</label>
                                            <input
                                                :name="'item_rows[' + index + '][item_name]'"
                                                x-model="row.item_name"
                                                type="text"
                                                class="erp-input"
                                                placeholder="Nama item / layanan">
                                        </div>
                                        <div>
                                            <label class="erp-label">Description</label>
                                            <input
                                                :name="'item_rows[' + index + '][description]'"
                                                x-model="row.description"
                                                type="text"
                                                class="erp-input"
                                                placeholder="Deskripsi singkat item">
                                        </div>
                                        <div>
                                            <label class="erp-label">Amount</label>
                                            <input
                                                :name="'item_rows[' + index + '][amount]'"
                                                x-model="row.amount"
                                                type="number"
                                                min="0"
                                                step="0.01"
                                                class="erp-input"
                                                placeholder="0.00">
                                        </div>
                                        <div class="flex items-end">
                                            <x-button variant="ghost" type="button" x-on:click="removeRow(index)">Remove</x-button>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <div class="flex justify-start">
                                <x-button variant="secondary" type="button" x-on:click="addRow()">Add Row</x-button>
                            </div>
                        </div>
                    </x-card>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Subtotal</p>
                            <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900" x-text="currency(subtotal)"></p>
                        </div>
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total</p>
                            <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900" x-text="currency(total)"></p>
                        </div>
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Paid Amount</p>
                            <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900" x-text="currency(paidAmount)"></p>
                        </div>
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Remaining Amount</p>
                            <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900" x-text="currency(remainingAmount)"></p>
                        </div>
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Payment Status</p>
                            <div class="mt-3 flex items-center gap-3">
                                <span
                                    class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.16em]"
                                    :class="paymentBadgeClass"
                                    x-text="paymentStatus.label"
                                ></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200/80 pt-6">
                        <x-button
                            variant="secondary"
                            type="button"
                            x-on:click="resetRows(); $refs.form.reset()"
                        >
                            Reset
                        </x-button>
                        @if ($salesInvoice)
                            <x-button variant="secondary" :href="route('sales-invoices.print', $salesInvoice->uuid)">Print Invoice</x-button>
                            <x-button variant="secondary" :href="route('sales-invoices.export-pdf', $salesInvoice->uuid)">Export PDF</x-button>
                        @else
                            <x-button variant="secondary" type="button" disabled>Print Invoice</x-button>
                            <x-button variant="secondary" type="button" disabled>Export PDF</x-button>
                        @endif
                        <x-button type="submit">Save Invoice</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
