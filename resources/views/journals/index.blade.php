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
        <span class="font-semibold text-slate-600">General Journal</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Transaction"
            title="General Journal"
            description="Kelola daftar jurnal umum, telusuri transaksi, dan buka detail jurnal untuk edit atau cetak.">
            <x-slot name="actions">
                <x-button :href="route('journals.create')">Create Journal</x-button>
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

        <form method="GET" action="{{ route('journals.index') }}">
            <x-filter-bar>
                <x-input
                    label="Search"
                    name="search"
                    :value="request('search')"
                    placeholder="Cari no transaksi, cabang, user, atau keterangan" />

                <x-select
                    label="Branch"
                    name="cabang_id"
                    placeholder="Semua branch"
                    :selected="request('cabang_id')"
                    :options="$branchOptions" />

                <x-select
                    label="Transaction Type"
                    name="jenis_transaksi"
                    placeholder="Semua tipe"
                    :selected="request('jenis_transaksi')"
                    :options="$transactionTypeOptions" />

                <x-input
                    label="Date From"
                    name="tanggal_from"
                    type="date"
                    :value="request('tanggal_from')" />

                <x-input
                    label="Date To"
                    name="tanggal_to"
                    type="date"
                    :value="request('tanggal_to')" />

                <x-slot name="actions">
                    <x-button variant="secondary" :href="route('journals.index')">Reset</x-button>
                    <x-button type="submit">Apply</x-button>
                </x-slot>
            </x-filter-bar>
        </form>

        <x-card title="Journal List" description="Daftar jurnal umum terbaru dengan ringkasan branch, tipe transaksi, dan total nominal.">
            @if ($records->count() > 0)
                <x-table :headers="['No Trans', 'Date', 'Branch', 'Transaction Type', 'Description', 'Entries', 'Total', 'Actions']">
                    @foreach ($records as $journal)
                        @php
                            $entryCount = $journal->details->count();
                            $totalNominal = $journal->details->sum('nominal');
                        @endphp
                        <tr>
                            <td class="px-4 py-4 font-semibold text-blue-700">{{ $journal->no_trans }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $journal->tanggal->format('d M Y') }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $journal->branch?->name ?? '-' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ str($journal->jenis_transaksi)->replace('_', ' ')->title() }}</td>
                            <td class="px-4 py-4 text-slate-500">{{ $journal->keterangan ?: '-' }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $entryCount }} rows</td>
                            <td class="px-4 py-4 text-slate-900">Rp {{ number_format((float) $totalNominal, 2, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-button variant="ghost" size="sm" :href="route('journals.show', $journal->uuid)">Detail</x-button>
                                    <x-button variant="ghost" size="sm" :href="route('journals.edit', $journal->uuid)">Edit</x-button>
                                    <x-button variant="secondary" size="sm" :href="route('journals.print', $journal->uuid)">Print</x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state
                    title="Belum ada jurnal umum"
                    description="Tambahkan jurnal pertama untuk mulai mencatat transaksi akuntansi perusahaan.">
                    <x-button :href="route('journals.create')">Create Journal</x-button>
                </x-empty-state>
            @endif
        </x-card>

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
