<x-card title="Invoice Items" description="Rincian item atau deskripsi penagihan pada invoice penjualan.">
    @if (count($invoiceRows) > 0)
        <x-table :headers="['No', 'Item', 'Description', 'Amount']">
            @foreach ($invoiceRows as $index => $row)
                <tr>
                    <td class="px-4 py-4 font-semibold text-slate-500">{{ $index + 1 }}</td>
                    <td class="px-4 py-4 font-semibold text-slate-900">{{ $row['item_name'] ?: '-' }}</td>
                    <td class="px-4 py-4 text-slate-600">{{ $row['description'] ?: '-' }}</td>
                    <td class="px-4 py-4 text-right font-semibold text-slate-900">
                        Rp {{ number_format((float) $row['amount'], 2, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            <tr class="bg-slate-50/80">
                <td colspan="3" class="px-4 py-4 text-right text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Total</td>
                <td class="px-4 py-4 text-right text-base font-black text-slate-900">
                    Rp {{ number_format((float) $salesInvoice->total, 2, ',', '.') }}
                </td>
            </tr>
        </x-table>
    @else
        <x-empty-state
            title="Belum ada item invoice"
            description="Invoice ini belum memiliki rincian item yang bisa ditampilkan.">
        </x-empty-state>
    @endif
</x-card>
