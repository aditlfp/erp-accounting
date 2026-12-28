<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <a href="{{ route($routePrefix.'.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">Master Data</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <a href="{{ route($routePrefix.'.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">{{ $moduleName }}</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $title }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Master Data Form"
            :title="$title"
            :description="$description">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route($routePrefix.'.index')">Kembali</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        <x-card :title="$title" description="Isi data dengan lengkap lalu simpan perubahan untuk memperbarui master data.">
            <form method="POST" action="{{ $formAction }}" class="space-y-6">
                @csrf
                @if ($formMethod !== 'POST')
                    @method($formMethod)
                @endif

                @include($fieldsPartial)

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200/80 pt-6">
                    <x-button variant="secondary" :href="route($routePrefix.'.index')">Batal</x-button>
                    <x-button type="submit">Simpan {{ $moduleName }}</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
