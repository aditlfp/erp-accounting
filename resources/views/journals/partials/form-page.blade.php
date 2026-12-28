<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Transaksi</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <a href="{{ route('journals.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">General Journal</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $title }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="General Journal"
            :title="$title"
            :description="$description">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('journals.index')">Back to List</x-button>
                @if ($journal)
                    <x-button variant="secondary" :href="route('journals.print', $journal->uuid)">Print</x-button>
                @else
                    <x-button variant="secondary" type="button" disabled>Print</x-button>
                @endif
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        <div
            x-data="journalForm({
                initialDebitRows: @js($journalRows['debit']),
                initialCreditRows: @js($journalRows['credit']),
                chartAccountOptions: @js($chartAccountOptions),
            })"
            class="space-y-6"
        >
            <x-card title="Journal Form" description="Lengkapi header transaksi lalu susun baris debit dan kredit sampai status balance menjadi seimbang.">
                <form method="POST" action="{{ $formAction }}" x-ref="form" class="space-y-8">
                    @csrf
                    @if ($formMethod !== 'POST')
                        @method($formMethod)
                    @endif

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        <div>
                            @if ($journal)
                                <x-input
                                    label="Transaction Number"
                                    name="no_trans"
                                    :value="old('no_trans', $generatedNumber)"
                                    readonly
                                    :error="$errors->first('no_trans')" />
                            @else
                                <x-input
                                    label="Transaction Number"
                                    name="no_trans_preview"
                                    :value="$generatedNumber"
                                    readonly />
                                <input type="hidden" name="no_trans" value="{{ old('no_trans') }}">
                            @endif
                        </div>
                        <div>
                            <x-select
                                label="Transaction Type"
                                name="jenis_transaksi"
                                placeholder="Pilih tipe transaksi"
                                :selected="old('jenis_transaksi', $journal?->jenis_transaksi)"
                                :options="$transactionTypeOptions"
                                :error="$errors->first('jenis_transaksi')" />
                        </div>
                        <div>
                            <x-select
                                label="Branch"
                                name="cabang_id"
                                placeholder="Pilih branch"
                                :selected="old('cabang_id', $journal?->cabang_id)"
                                :options="$branchOptions"
                                :error="$errors->first('cabang_id')" />
                        </div>
                        <div>
                            <x-input
                                label="Date"
                                name="tanggal"
                                type="date"
                                :value="old('tanggal', $journal?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d'))"
                                :error="$errors->first('tanggal')" />
                        </div>
                    </div>

                    <div>
                        <x-textarea
                            label="Description"
                            name="keterangan"
                            rows="3"
                            :value="old('keterangan', $journal?->keterangan)"
                            placeholder="Keterangan transaksi jurnal"
                            :error="$errors->first('keterangan')" />
                    </div>

                    <div class="grid gap-6 xl:grid-cols-2">
                        @include('journals.partials.row-section', [
                            'title' => 'Debit Rows',
                            'rowType' => 'debit',
                            'buttonLabel' => 'Add Debit Row',
                            'totalLabel' => 'Total Debit',
                        ])

                        @include('journals.partials.row-section', [
                            'title' => 'Credit Rows',
                            'rowType' => 'credit',
                            'buttonLabel' => 'Add Credit Row',
                            'totalLabel' => 'Total Credit',
                        ])
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total Debit</p>
                            <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900" x-text="currency(totalDebit)"></p>
                        </div>
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total Credit</p>
                            <p class="mt-2 text-2xl font-black tracking-[-0.03em] text-slate-900" x-text="currency(totalCredit)"></p>
                        </div>
                        <div class="erp-panel-muted px-5 py-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Balance Indicator</p>
                            <div class="mt-3 flex items-center gap-3">
                                <span
                                    class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.16em]"
                                    :class="balanceBadgeClass"
                                    x-text="balanceStatus.label"
                                ></span>
                                <span class="text-sm font-medium text-slate-600" x-text="balanceDifferenceLabel"></span>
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
                        @if ($journal)
                            <x-button variant="secondary" :href="route('journals.print', $journal->uuid)">Print</x-button>
                        @else
                            <x-button variant="secondary" type="button" disabled>Print</x-button>
                        @endif
                        <x-button type="submit">Save Journal</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
