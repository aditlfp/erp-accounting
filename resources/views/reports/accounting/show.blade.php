<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Accounting Reports</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $title }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header eyebrow="Accounting Reports" :title="$title" :description="$description">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('reports.accounting.print', ['report' => $reportKey] + request()->query())">Print</x-button>
                <x-button variant="secondary" :href="route('reports.accounting.export-pdf', ['report' => $reportKey] + request()->query())">Export PDF</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('reports.accounting.partials.filters', ['action' => route('reports.accounting.'.$reportKey)])
        @include('reports.accounting.partials.summary-cards')
        @if (!empty($formula))
            <x-alert variant="info" title="Formula">{{ $formula }}</x-alert>
        @endif
        @include('reports.accounting.partials.tables')
    </div>
</x-app-layout>
