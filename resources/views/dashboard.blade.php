<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ __('Dashboard') }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Overview"
            title="Dashboard Ringkasan"
            description="Pantau performa jurnal, posisi keuangan, aktivitas terbaru, dan akses cepat ke modul inti ERP Accounting.">
            <x-slot name="actions">
                <x-button variant="secondary" :href="route('journals.index')">{{ __('View Journal') }}</x-button>
                <x-button :href="route('journals.create')">{{ __('New Entry') }}</x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($summaryCards as $card)
                <x-stat-card
                    :label="$card['label']"
                    :value="$card['value']"
                    :meta="$card['meta']"
                    :trend="$card['trend']" />
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-12">
            <x-chart-card class="xl:col-span-8" title="Cash Flow Chart" description="Inflow dan outflow kas 6 bulan terakhir berdasarkan akun kas dan bank.">
                @php
                    $cashMax = max(1, $cashFlowChart['max']);
                @endphp
                <div class="flex h-72 items-end gap-4 overflow-x-auto">
                    @foreach ($cashFlowChart['points'] as $point)
                        @php
                            $inflowHeight = max(6, ($point['inflow'] / $cashMax) * 100);
                            $outflowHeight = max(6, ($point['outflow'] / $cashMax) * 100);
                        @endphp
                        <div class="flex flex-1 flex-col items-center gap-3">
                            <div class="flex h-56 items-end gap-2">
                                <div class="w-4 rounded-t-sm bg-blue-600" style="height: {{ $inflowHeight }}%;"></div>
                                <div class="w-4 rounded-t-sm bg-slate-300" style="height: {{ $outflowHeight }}%;"></div>
                            </div>
                            <div class="text-center">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">{{ $point['label'] }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ 'Rp '.number_format($point['inflow'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 flex flex-wrap gap-4 text-xs font-semibold text-slate-500">
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>{{ __('Inflow') }}</span>
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>{{ __('Outflow') }}</span>
                </div>
            </x-chart-card>

            <div class="min-w-0 space-y-6 xl:col-span-4">
                <x-card title="Quick Actions" description="Jalur cepat untuk pekerjaan yang paling sering dilakukan.">
                    <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-1">
                        @foreach ($quickActions as $action)
                            <x-button :href="$action['route']" :variant="$action['variant']">{{ $action['label'] }}</x-button>
                        @endforeach
                    </div>
                </x-card>

                <x-card title="Latest Activities" description="Aktivitas terbaru dari jurnal dan master data.">
                    <div class="space-y-4">
                        @forelse ($latestActivities as $activity)
                            <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-slate-50 px-4 py-4">
                                <div class="text-sm font-semibold text-blue-700">
                                    {{ $activity['badge'] }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-slate-900">{{ $activity['title'] }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $activity['description'] }}</p>
                                </div>
                                <p class="shrink-0 text-xs font-medium text-slate-400">{{ $activity['time']?->diffForHumans() ?? '—' }}</p>
                            </div>
                        @empty
                            <x-empty-state
                                title="Belum ada aktivitas"
                                description="Aktivitas terbaru akan muncul setelah jurnal dan master data mulai dipakai." />
                        @endforelse
                    </div>
                </x-card>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.2fr_1fr_1fr]">
            <x-chart-card title="Profit/Loss Chart" description="Laba rugi bulanan 6 bulan terakhir berdasarkan akun pendapatan dan beban.">
                @php
                    $profitMax = max(1, $profitLossChart['max']);
                @endphp
                <div class="flex h-72 items-end gap-4 overflow-x-auto">
                    @foreach ($profitLossChart['points'] as $point)
                        @php
                            $height = max(8, (abs($point['profit']) / $profitMax) * 100);
                            $barClass = $point['profit'] >= 0 ? 'bg-emerald-500' : 'bg-red-500';
                        @endphp
                        <div class="flex flex-1 flex-col items-center gap-3">
                            <div class="flex h-56 items-end">
                                <div class="w-8 rounded-t-sm {{ $barClass }}" style="height: {{ $height }}%;"></div>
                            </div>
                            <div class="text-center">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">{{ $point['label'] }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ 'Rp '.number_format($point['profit'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-chart-card>

            <x-chart-card title="Outstanding Receivables vs Payables" description="Perbandingan posisi piutang dan hutang saat ini.">
                @php
                    $receivableMax = max(1, $receivablesPayablesChart['max']);
                @endphp
                <div class="space-y-6">
                    @foreach ($receivablesPayablesChart['points'] as $point)
                        @php
                            $width = ($point['value'] / $receivableMax) * 100;
                            $barClass = $point['variant'] === 'blue' ? 'bg-blue-600' : 'bg-slate-500';
                        @endphp
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-4">
                                <p class="text-sm font-semibold text-slate-700">{{ $point['label'] }}</p>
                                <p class="text-sm font-black text-slate-900">{{ 'Rp '.number_format($point['value'], 2, ',', '.') }}</p>
                            </div>
                            <div class="h-4 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $barClass }}" style="width: {{ max(8, $width) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-chart-card>

            <div class="space-y-6">
                <x-card title="Unpaid Invoice Summary" description="Placeholder hingga modul invoice tersedia.">
                    <div class="space-y-3">
                        <p class="text-3xl font-black tracking-[-0.03em] text-slate-900">{{ number_format($invoiceSummary['unpaid']['count']) }}</p>
                        <p class="text-sm font-semibold text-slate-500">{{ 'Rp '.number_format($invoiceSummary['unpaid']['amount'], 2, ',', '.') }}</p>
                        <p class="text-sm leading-6 text-slate-500">{{ $invoiceSummary['unpaid']['description'] }}</p>
                    </div>
                </x-card>

                <x-card title="Due Soon Invoice Summary" description="Akan hidup penuh setelah modul piutang dan hutang tersedia.">
                    <div class="space-y-3">
                        <p class="text-3xl font-black tracking-[-0.03em] text-slate-900">{{ number_format($invoiceSummary['dueSoon']['count']) }}</p>
                        <p class="text-sm font-semibold text-slate-500">{{ 'Rp '.number_format($invoiceSummary['dueSoon']['amount'], 2, ',', '.') }}</p>
                        <p class="text-sm leading-6 text-slate-500">{{ $invoiceSummary['dueSoon']['description'] }}</p>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
