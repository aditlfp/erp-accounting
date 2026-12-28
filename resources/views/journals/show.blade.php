<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-medium text-slate-400">Transaksi</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <a href="{{ route('journals.index') }}" class="font-medium text-slate-400 transition hover:text-slate-600">General Journal</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ $journal->no_trans }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="General Journal Detail"
            :title="$journal->no_trans"
            description="Lihat ringkasan jurnal, detail akun, dan total transaksi sebelum mencetak atau mengedit.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('journals.index')">Back</x-button>
                <x-button variant="secondary" :href="route('journals.print', $journal->uuid)">Print</x-button>
                <x-button :href="route('journals.edit', $journal->uuid)">Edit</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @if (session('success'))
            <x-alert variant="success" title="Perubahan disimpan">
                {{ session('success') }}
            </x-alert>
        @endif

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Transaction Type" :value="str($journal->jenis_transaksi)->replace('_', ' ')->title()->toString()" :meta="$journal->tanggal->format('d M Y')" trend="Header" />
            <x-stat-card label="Branch" :value="$journal->branch?->name ?? '-'" :meta="$journal->branch?->code ?? '-'" trend="Branch" />
            <x-stat-card label="Total Debit" :value="'Rp '.number_format($totals['total_debit'], 2, ',', '.')" :meta="'Rows: '.$journal->details->where('posisi', 'debit')->count()" trend="Debit" />
            <x-stat-card label="Total Credit" :value="'Rp '.number_format($totals['total_credit'], 2, ',', '.')" :meta="'Rows: '.$journal->details->where('posisi', 'kredit')->count()" trend="Credit" />
        </div>

        <x-card title="Journal Information" description="Ringkasan header transaksi jurnal umum.">
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Transaction Number</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $journal->no_trans }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Created By</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $journal->user?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Description</p>
                    <p class="mt-2 text-sm font-medium text-slate-700">{{ $journal->keterangan ?: '-' }}</p>
                </div>
            </div>
        </x-card>

        @include('journals.partials.detail-table', ['journal' => $journal, 'totals' => $totals])
    </div>
</x-app-layout>
