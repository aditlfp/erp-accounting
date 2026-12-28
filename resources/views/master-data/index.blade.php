<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Master Data</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $title }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Master Data"
            :title="$title"
            :description="$description">
            <x-slot name="actions">
                <x-button :href="route($routePrefix.'.create')">Tambah {{ $moduleName }}</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        @if (session('success'))
            <x-alert variant="success" title="Perubahan disimpan">
                {{ session('success') }}
            </x-alert>
        @endif

        <form method="GET" action="{{ route($routePrefix.'.index') }}">
            <x-filter-bar>
                <x-input
                    label="Search"
                    name="search"
                    :value="request('search')"
                    :placeholder="$searchPlaceholder ?? 'Cari data...'" />

                @if (! empty($filterPartial))
                    @include($filterPartial)
                @endif

                <x-select
                    label="Status"
                    name="status"
                    placeholder="Semua status"
                    :selected="request('status')"
                    :options="[
                        'active' => 'Aktif',
                        'inactive' => 'Nonaktif',
                    ]" />

                <x-slot name="actions">
                    <x-button variant="secondary" :href="route($routePrefix.'.index')">Reset</x-button>
                    <x-button type="submit">Terapkan</x-button>
                </x-slot>
            </x-filter-bar>
        </form>

        <x-card :title="'Daftar '.$moduleNamePlural" description="Gunakan pencarian dan aksi baris untuk mengelola data master secara cepat.">
            @if ($records->count() > 0)
                <x-table :headers="$tableHeaders">
                    @foreach ($records as $item)
                        @include($rowPartial, ['item' => $item, 'routePrefix' => $routePrefix, 'moduleName' => $moduleName])
                    @endforeach
                </x-table>
            @else
                <x-empty-state :title="$emptyStateTitle" :description="$emptyStateDescription">
                    <x-button :href="route($routePrefix.'.create')">Tambah {{ $moduleName }}</x-button>
                </x-empty-state>
            @endif
        </x-card>

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
