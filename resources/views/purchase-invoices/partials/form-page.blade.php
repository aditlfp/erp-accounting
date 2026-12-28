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
        <a href="{{ route('purchase-invoices.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">Purchase Invoice</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $title }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Purchase Invoice"
            :title="$title"
            :description="$description">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('purchase-invoices.index')">Back to List</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        <x-card title="Purchase Invoice Form" description="Isi header invoice pembelian supplier untuk membentuk hutang usaha.">
            <form method="POST" action="{{ $formAction }}" class="space-y-8">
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
                            label="Supplier"
                            name="supplier_id"
                            placeholder="Pilih supplier"
                            :selected="old('supplier_id', $purchaseInvoice?->supplier_id)"
                            :options="$supplierOptions"
                            :error="$errors->first('supplier_id')" />
                    </div>
                    <div>
                        @if ($purchaseInvoice)
                            <x-input
                                label="Branch"
                                :value="$purchaseInvoice->branch?->name ?? '-'"
                                readonly
                                :error="$errors->first('cabang_id')" />
                            <input type="hidden" name="cabang_id" value="{{ old('cabang_id', $purchaseInvoice->cabang_id) }}">
                        @else
                            <x-select
                                label="Branch"
                                name="cabang_id"
                                placeholder="Pilih branch"
                                :selected="old('cabang_id', $purchaseInvoice?->cabang_id)"
                                :options="$branchOptions"
                                :error="$errors->first('cabang_id')" />
                        @endif
                    </div>
                    <div>
                        <x-input
                            label="Invoice Date"
                            name="tanggal"
                            type="date"
                            :value="old('tanggal', $purchaseInvoice?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d'))"
                            :readonly="$purchaseInvoice !== null"
                            :error="$errors->first('tanggal')" />
                    </div>
                    <div>
                        <x-input
                            label="Due Date"
                            name="jatuh_tempo"
                            type="date"
                            :value="old('jatuh_tempo', $purchaseInvoice?->jatuh_tempo?->format('Y-m-d') ?? now()->addDays(14)->format('Y-m-d'))"
                            :error="$errors->first('jatuh_tempo')" />
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input
                            label="Total"
                            name="total"
                            type="number"
                            min="0"
                            step="0.01"
                            :value="old('total', $purchaseInvoice?->total)"
                            :error="$errors->first('total')" />
                    </div>
                    <div>
                        <x-input
                            label="Paid Amount"
                            :value="number_format((float) ($purchaseInvoice?->paid_amount ?? 0), 2, '.', '')"
                            readonly />
                    </div>
                </div>

                <div>
                    <x-textarea
                        label="Description"
                        name="keterangan"
                        rows="3"
                        :value="old('keterangan', $purchaseInvoice?->keterangan)"
                        placeholder="Keterangan invoice pembelian"
                        :error="$errors->first('keterangan')" />
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="erp-panel-muted px-5 py-4">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Status</p>
                        @php
                            $statusValue = old('status_paid', $purchaseInvoice?->status_paid ?? 'unpaid');
                            $statusVariant = match ($statusValue) {
                                'paid' => 'success',
                                'partial' => 'info',
                                default => 'warning',
                            };
                        @endphp
                        <div class="mt-3">
                            <x-badge :variant="$statusVariant">{{ strtoupper($statusValue) }}</x-badge>
                        </div>
                    </div>
                    <div class="erp-panel-muted px-5 py-4">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Remaining Amount</p>
                        <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900">
                            Rp {{ number_format((float) old('remaining_amount', $purchaseInvoice?->remaining_amount ?? 0), 2, ',', '.') }}
                        </p>
                    </div>
                    <div class="erp-panel-muted px-5 py-4">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Workflow</p>
                        <p class="mt-2 text-sm font-medium text-slate-700">Penyimpanan invoice akan posting jurnal hutang usaha.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200/80 pt-6">
                    <x-button variant="secondary" :href="$purchaseInvoice ? route('purchase-invoices.edit', $purchaseInvoice->uuid) : route('purchase-invoices.create')">Reset</x-button>
                    <x-button type="submit">Save Invoice</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
