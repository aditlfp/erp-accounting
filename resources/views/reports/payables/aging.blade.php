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
        <span class="font-semibold text-slate-600">Aging Payable Report</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Payable Reports"
            title="Aging Payable Report"
            description="Aging-focused payable report to monitor overdue concentration across supplier buckets.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('reports.payables.supplier')">Supplier Payable Report</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('reports.payables.partials.filters', ['action' => route('reports.payables.aging')])
        @include('reports.payables.partials.summary-cards')
        @include('reports.payables.partials.table', [
            'title' => 'Aging Payable Table',
            'description' => 'Invoice aging detail by supplier, due date, outstanding amount, and aging bucket.',
        ])

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
