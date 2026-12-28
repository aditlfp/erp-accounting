<x-card :title="$title" description="Pilih akun dan nominal untuk setiap baris lalu tambahkan atau hapus sesuai kebutuhan.">
    <div class="space-y-4">
        <template x-for="(row, index) in {{ $rowType }}Rows" :key="`${'{{ $rowType }}'}-${index}`">
            <div class="rounded-2xl border border-slate-200/80 bg-slate-50 p-4">
                <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_220px_auto] md:items-end">
                    <div>
                        <label class="erp-label">Chart Account</label>
                        <select class="erp-input" :name="`{{ $rowType }}_rows[${index}][chart_account_id]`" x-model="row.chart_account_id">
                            <option value="">Pilih akun</option>
                            <template x-for="[value, label] in Object.entries(chartAccountOptions)" :key="value">
                                <option :value="value" x-text="label"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="erp-label">Nominal</label>
                        <input
                            class="erp-input"
                            type="number"
                            min="0"
                            step="0.01"
                            :name="`{{ $rowType }}_rows[${index}][nominal]`"
                            x-model="row.nominal"
                            placeholder="0.00">
                    </div>

                    <div class="flex items-center justify-end">
                        <x-button
                            variant="danger"
                            size="sm"
                            type="button"
                            x-on:click="removeRow('{{ $rowType }}', index)"
                        >
                            Remove
                        </x-button>
                    </div>
                </div>
            </div>
        </template>

        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-slate-500">
                {{ $totalLabel }}:
                <span class="font-semibold text-slate-900" x-text="currency({{ $rowType === 'debit' ? 'totalDebit' : 'totalCredit' }})"></span>
            </p>

            <x-button
                variant="secondary"
                type="button"
                x-on:click="addRow('{{ $rowType }}')"
            >
                {{ $buttonLabel }}
            </x-button>
        </div>
    </div>
</x-card>
