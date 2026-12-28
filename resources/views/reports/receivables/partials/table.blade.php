<x-card :title="$title" :description="$description">
    @if ($records->count() > 0)
        <x-table :headers="['Customer', 'Invoice', 'Due Date', 'Outstanding', 'Age in Days', 'Aging Bucket', 'Status']">
            @foreach ($records as $invoice)
                <tr>
                    <td class="px-4 py-4 text-slate-700">{{ $invoice->customer?->name ?? '-' }}</td>
                    <td class="px-4 py-4 font-semibold text-blue-700">{{ $invoice->invoice_no }}</td>
                    <td class="px-4 py-4 text-slate-600">{{ $invoice->jatuh_tempo->format('d M Y') }}</td>
                    <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $invoice->remaining_amount, 2, ',', '.') }}</td>
                    <td class="px-4 py-4 text-slate-600">{{ $invoice->report_age_days }}</td>
                    <td class="px-4 py-4 text-slate-600">{{ $invoice->report_aging_bucket }}</td>
                    <td class="px-4 py-4">
                        <x-badge :variant="$invoice->report_status_variant">{{ strtoupper($invoice->report_status) }}</x-badge>
                    </td>
                </tr>
            @endforeach
        </x-table>
    @else
        <x-empty-state
            title="No receivable records found"
            description="No receivable data matches the selected date, branch, and customer filters.">
        </x-empty-state>
    @endif
</x-card>
