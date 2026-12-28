<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Print {{ $journal->no_trans }}</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="bg-white text-slate-900">
        <div class="mx-auto max-w-4xl px-6 py-8">
            <div class="flex items-start justify-between border-b border-slate-200 pb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-slate-400">ERP Accounting</p>
                    <h1 class="mt-2 text-3xl font-black tracking-[-0.03em] text-slate-900">General Journal</h1>
                    <p class="mt-2 text-sm text-slate-500">Dokumen cetak jurnal umum.</p>
                </div>
                <div class="text-right text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">{{ $journal->no_trans }}</p>
                    <p>{{ $journal->tanggal->format('d M Y') }}</p>
                    <p>{{ $journal->branch?->name ?? '-' }}</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Transaction Type</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ str($journal->jenis_transaksi)->replace('_', ' ')->title() }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Created By</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $journal->user?->name ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Description</p>
                    <p class="mt-2 text-sm text-slate-700">{{ $journal->keterangan ?: '-' }}</p>
                </div>
            </div>

            <div class="mt-8">
                @include('journals.partials.detail-table', ['journal' => $journal, 'totals' => $totals])
            </div>
        </div>

        <script>
            window.addEventListener('load', () => window.print());
        </script>
    </body>
</html>
