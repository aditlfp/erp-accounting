@if (in_array($reportKey, ['opening-balance', 'ending-balance'], true))
    <x-card title="Account Balance Table" description="Daftar saldo akun berdasarkan posisi debit dan kredit.">
        @if ($rows->count() > 0)
            <x-table :headers="['Account Code', 'Account Name', 'Type', 'Debit', 'Credit', 'Net Balance']">
                @foreach ($rows as $row)
                    <tr>
                        <td class="px-4 py-4 font-semibold text-blue-700">{{ $row['kd_account'] }}</td>
                        <td class="px-4 py-4 text-slate-700">{{ $row['nm_account'] }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ $row['type_code'] }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['debit'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['credit'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['balance'], 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="No balance rows" description="No account balances found for the selected filters."></x-empty-state>
        @endif
    </x-card>
@elseif ($reportKey === 'general-ledger')
    <x-card title="General Ledger Table" description="Detail mutasi jurnal dengan saldo berjalan.">
        @if ($rows->count() > 0)
            <x-table :headers="['Date', 'Transaction No', 'Description', 'Debit', 'Credit', 'Running Balance']">
                @foreach ($rows as $row)
                    <tr>
                        <td class="px-4 py-4 text-slate-600">{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                        <td class="px-4 py-4 font-semibold text-blue-700">{{ $row['transaction_no'] }}</td>
                        <td class="px-4 py-4 text-slate-700">{{ $row['description'] ?: '-' }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['debit'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['credit'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['running_balance'], 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="No ledger rows" description="No general ledger data found for the selected filters."></x-empty-state>
        @endif
    </x-card>
@elseif ($reportKey === 'cash-flow')
    <x-card title="Cash Flow Table" description="Arus kas per tipe transaksi jurnal.">
        @if ($rows->count() > 0)
            <x-table :headers="['Transaction Type', 'Inflow', 'Outflow', 'Net']">
                @foreach ($rows as $row)
                    <tr>
                        <td class="px-4 py-4 text-slate-700">{{ $row['transaction_type'] }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['inflow'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['outflow'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['net'], 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="No cash flow rows" description="No cash movement found for the selected filters."></x-empty-state>
        @endif
    </x-card>
@elseif ($reportKey === 'profit-and-loss')
    <div class="grid gap-6 xl:grid-cols-2">
        <x-card title="Pendapatan" description="Akun pendapatan periode berjalan.">
            @if (count($rows['revenues']) > 0)
                <x-table :headers="['Account Code', 'Account Name', 'Amount']">
                    @foreach ($rows['revenues'] as $row)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $row['kd_account'] }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $row['nm_account'] }}</td>
                            <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['amount'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state title="No revenue rows" description="No revenue accounts found in this period."></x-empty-state>
            @endif
        </x-card>
        <x-card title="Biaya" description="Akun biaya periode berjalan.">
            @if (count($rows['expenses']) > 0)
                <x-table :headers="['Account Code', 'Account Name', 'Amount']">
                    @foreach ($rows['expenses'] as $row)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $row['kd_account'] }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $row['nm_account'] }}</td>
                            <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['amount'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state title="No expense rows" description="No expense accounts found in this period."></x-empty-state>
            @endif
        </x-card>
    </div>
@elseif ($reportKey === 'balance-sheet')
    <x-card title="Balance Sheet Equation" description="Persamaan akuntansi berdasarkan data jurnal hingga akhir periode.">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="erp-panel-muted px-5 py-4">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Aktiva</p>
                <p class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format((float) $summary['aktiva'], 2, ',', '.') }}</p>
            </div>
            <div class="erp-panel-muted px-5 py-4">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Hutang + Modal</p>
                <p class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format((float) ($summary['hutang'] + $summary['modal']), 2, ',', '.') }}</p>
            </div>
            <div class="erp-panel-muted px-5 py-4">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Selisih</p>
                <p class="mt-2 text-2xl font-black text-slate-900">Rp {{ number_format((float) $summary['selisih'], 2, ',', '.') }}</p>
            </div>
        </div>
        @if (!empty($formula))
            <p class="mt-4 text-sm font-semibold text-slate-600">Formula: {{ $formula }}</p>
        @endif
    </x-card>
@elseif ($reportKey === 'consolidated-balance-sheet')
    <x-card title="Consolidated Balance Sheet Table" description="Konsolidasi neraca per cabang.">
        @if ($rows->count() > 0)
            <x-table :headers="['Branch', 'Aktiva', 'Hutang', 'Modal', 'Selisih']">
                @foreach ($rows as $row)
                    <tr>
                        <td class="px-4 py-4 text-slate-700">{{ $row['branch_name'] }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['aktiva'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['hutang'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['modal'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['selisih'], 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="No consolidated balance sheet rows" description="No branch balance sheet data found for this period."></x-empty-state>
        @endif
    </x-card>
@elseif ($reportKey === 'consolidated-profit-and-loss')
    <x-card title="Consolidated Profit and Loss Table" description="Konsolidasi laba rugi per cabang.">
        @if ($rows->count() > 0)
            <x-table :headers="['Branch', 'Total Pendapatan', 'Total Biaya', 'Laba Rugi']">
                @foreach ($rows as $row)
                    <tr>
                        <td class="px-4 py-4 text-slate-700">{{ $row['branch_name'] }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['total_pendapatan'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['total_biaya'], 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $row['laba_rugi'], 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="No consolidated profit and loss rows" description="No branch profit and loss data found for this period."></x-empty-state>
        @endif
    </x-card>
@endif
