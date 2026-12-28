<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Reports</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">Aging Receivable Report</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Receivable Reports"
            title="Aging Receivable Report"
            description="Aging-focused receivable report to monitor overdue concentration across buckets.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('reports.receivables.customer')">Customer Receivable Report</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('reports.receivables.partials.filters', ['action' => route('reports.receivables.aging')])
        @include('reports.receivables.partials.summary-cards')
        @include('reports.receivables.partials.table', [
            'title' => 'Aging Receivable Table',
            'description' => 'Invoice aging detail by customer, due date, outstanding amount, and aging bucket.',
        ])

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
