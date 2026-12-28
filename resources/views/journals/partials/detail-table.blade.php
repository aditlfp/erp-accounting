<x-card title="Journal Details" description="Daftar akun debit dan kredit yang membentuk jurnal ini.">
    <x-table :headers="['Position', 'Account', 'Type Account', 'Nominal']">
        @foreach ($journal->details as $detail)
            <tr>
                <td class="px-4 py-4">
                    <x-badge :variant="$detail->posisi === 'debit' ? 'info' : 'warning'">
                        {{ strtoupper($detail->posisi) }}
                    </x-badge>
                </td>
                <td class="px-4 py-4 text-slate-900">
                    {{ $detail->chartAccount?->kd_account }} - {{ $detail->chartAccount?->nm_account }}
                </td>
                <td class="px-4 py-4 text-slate-600">{{ $detail->chartAccount?->typeAccount?->name ?? '-' }}</td>
                <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $detail->nominal, 2, ',', '.') }}</td>
            </tr>
        @endforeach
    </x-table>

    <div class="mt-5 grid gap-4 md:grid-cols-3">
        <div class="erp-panel-muted px-5 py-4">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total Debit</p>
            <p class="mt-2 text-lg font-black text-slate-900">Rp {{ number_format($totals['total_debit'], 2, ',', '.') }}</p>
        </div>
        <div class="erp-panel-muted px-5 py-4">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total Credit</p>
            <p class="mt-2 text-lg font-black text-slate-900">Rp {{ number_format($totals['total_credit'], 2, ',', '.') }}</p>
        </div>
        <div class="erp-panel-muted px-5 py-4">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Balance Status</p>
            <div class="mt-3">
                <x-badge :variant="$totals['balance_status']['variant']">
                    {{ $totals['balance_status']['label'] }}
                </x-badge>
            </div>
        </div>
    </div>
</x-card>
