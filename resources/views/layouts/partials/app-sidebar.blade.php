@php
    $iconPaths = [
        'dashboard' => 'M3 13.5 12 4l9 9M4.5 10.5V20a1 1 0 0 0 1 1h4.5v-6h4v6H18.5a1 1 0 0 0 1-1v-9.5',
        'settings' => 'M10.325 4.317a1.724 1.724 0 0 1 3.35 0 1.724 1.724 0 0 0 2.573 1.066 1.724 1.724 0 0 1 2.898 1.675 1.724 1.724 0 0 0 1.065 2.572 1.724 1.724 0 0 1 0 3.35 1.724 1.724 0 0 0-1.065 2.573 1.724 1.724 0 0 1-2.898 1.675 1.724 1.724 0 0 0-2.573 1.066 1.724 1.724 0 0 1-3.35 0 1.724 1.724 0 0 0-2.572-1.066 1.724 1.724 0 0 1-2.898-1.675 1.724 1.724 0 0 0-1.066-2.573 1.724 1.724 0 0 1 0-3.35 1.724 1.724 0 0 0 1.066-2.572A1.724 1.724 0 0 1 7.753 5.383a1.724 1.724 0 0 0 2.572-1.066Z M12 15.25A3.25 3.25 0 1 0 12 8.75a3.25 3.25 0 0 0 0 6.5Z',
        'activity' => 'M3 3v18h18M7.5 14.5l3-3 2.5 2.5 4-5',
        'folder' => 'M3 6.75A2.25 2.25 0 0 1 5.25 4.5h4.379c.597 0 1.169.237 1.59.659l1.122 1.121c.422.422.994.66 1.591.66h4.818A2.25 2.25 0 0 1 21 9.19v8.06A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25V6.75Z',
        'book' => 'M4.5 5.25A2.25 2.25 0 0 1 6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25v13.5A2.25 2.25 0 0 1 17.25 21H6.75A2.25 2.25 0 0 1 4.5 18.75V5.25Z M8.25 7.5h7.5M8.25 11.25h7.5M8.25 15h5.25',
        'users' => 'M17 20.25v-1.5a4.5 4.5 0 0 0-4.5-4.5H7.5A4.5 4.5 0 0 0 3 18.75v1.5M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z',
        'building' => 'M3 21h18M5.25 21V5.25A2.25 2.25 0 0 1 7.5 3h9a2.25 2.25 0 0 1 2.25 2.25V21M9 7.5h1.5M13.5 7.5H15M9 11.25h1.5M13.5 11.25H15M12 21v-4.5',
        'map' => 'm9 19.5-5.5 1.5V5.25L9 3m0 16.5 6-2.25m0 0 5.5 1.5V3.75L15 2.25m0 15 0-15',
        'receipt' => 'M6 3h12a1 1 0 0 1 1 1v17l-3-2-3 2-3-2-3 2V4a1 1 0 0 1 1-1Z M9 7.5h6M9 11h6M9 14.5h4',
        'wallet' => 'M21 12V8.25A2.25 2.25 0 0 0 18.75 6H5.25A2.25 2.25 0 0 0 3 8.25v7.5A2.25 2.25 0 0 0 5.25 18h13.5A2.25 2.25 0 0 0 21 15.75V12Zm0 0h-4.5a1.5 1.5 0 0 0 0 3H21',
        'chart' => 'M3 3v18h18M7.5 14.5V17M12 9.5V17M16.5 6.5V17',
        'currency' => 'M12 3v18M8.25 7.5a3.75 3.75 0 0 1 7.5 0c0 2.07-1.68 3.75-3.75 3.75S8.25 12.93 8.25 15a3.75 3.75 0 0 0 7.5 0',
    ];

    $idLocale = app()->isLocale('id');
    $navSections = [
        [
            'label' => __('ui.sections.workspace'),
            'items' => [
                ['label' => __('ui.nav.dashboard'), 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard'), 'href' => route('dashboard')],
                ['label' => __('ui.nav.settings'), 'icon' => 'settings', 'active' => request()->routeIs('settings.*'), 'href' => route('settings.edit')],
                ['label' => __('ui.nav.activity_logs'), 'icon' => 'activity', 'active' => request()->routeIs('activity-logs.*'), 'href' => route('activity-logs.index')],
            ],
        ],
        [
            'label' => __('ui.sections.master_data'),
            'items' => [
                ['label' => __('ui.nav.type_account'), 'icon' => 'folder', 'active' => request()->routeIs('master-data.type-accounts.*'), 'href' => route('master-data.type-accounts.index')],
                ['label' => __('ui.nav.chart_of_account'), 'icon' => 'book', 'active' => request()->routeIs('master-data.chart-accounts.*'), 'href' => route('master-data.chart-accounts.index')],
                ['label' => __('ui.nav.customer'), 'icon' => 'users', 'active' => request()->routeIs('master-data.customers.*'), 'href' => route('master-data.customers.index')],
                ['label' => __('ui.nav.supplier'), 'icon' => 'users', 'active' => request()->routeIs('master-data.suppliers.*'), 'href' => route('master-data.suppliers.index')],
            ],
        ],
        [
            'label' => $idLocale ? 'Organisasi' : 'Organization',
            'items' => [
                ['label' => __('ui.nav.head_office'), 'icon' => 'building', 'active' => request()->routeIs('master-data.head-offices.*'), 'href' => route('master-data.head-offices.index')],
                ['label' => __('ui.nav.region'), 'icon' => 'map', 'active' => request()->routeIs('master-data.regions.*'), 'href' => route('master-data.regions.index')],
                ['label' => __('ui.nav.branch'), 'icon' => 'building', 'active' => request()->routeIs('master-data.branches.*'), 'href' => route('master-data.branches.index')],
                ['label' => __('ui.nav.user'), 'icon' => 'users', 'active' => request()->routeIs('master-data.users.*'), 'href' => route('master-data.users.index')],
            ],
        ],
        [
            'label' => $idLocale ? 'Jurnal' : 'Journal',
            'items' => [
                ['label' => __('ui.nav.general_journal'), 'icon' => 'book', 'active' => request()->routeIs('journals.*'), 'href' => route('journals.index')],
            ],
        ],
        [
            'label' => $idLocale ? 'Penjualan & Piutang' : 'Sales & Receivables',
            'items' => [
                ['label' => __('ui.nav.sales_invoice'), 'icon' => 'receipt', 'active' => request()->routeIs('sales-invoices.*'), 'href' => route('sales-invoices.index')],
                ['label' => __('ui.nav.receivable_payment'), 'icon' => 'wallet', 'active' => request()->routeIs('receivable-payments.*'), 'href' => route('receivable-payments.index')],
                ['label' => __('ui.nav.customer_receivable_report'), 'icon' => 'chart', 'active' => request()->routeIs('reports.receivables.customer'), 'href' => route('reports.receivables.customer')],
                ['label' => __('ui.nav.aging_receivable_report'), 'icon' => 'chart', 'active' => request()->routeIs('reports.receivables.aging'), 'href' => route('reports.receivables.aging')],
            ],
        ],
        [
            'label' => $idLocale ? 'Pembelian & Utang' : 'Purchases & Payables',
            'items' => [
                ['label' => __('ui.nav.purchase_invoice'), 'icon' => 'receipt', 'active' => request()->routeIs('purchase-invoices.*'), 'href' => route('purchase-invoices.index')],
                ['label' => __('ui.nav.payable_payment'), 'icon' => 'wallet', 'active' => request()->routeIs('payable-payments.*'), 'href' => route('payable-payments.index')],
                ['label' => __('ui.nav.supplier_payable_report'), 'icon' => 'chart', 'active' => request()->routeIs('reports.payables.supplier'), 'href' => route('reports.payables.supplier')],
                ['label' => __('ui.nav.aging_payable_report'), 'icon' => 'chart', 'active' => request()->routeIs('reports.payables.aging'), 'href' => route('reports.payables.aging')],
            ],
        ],
        [
            'label' => $idLocale ? 'Laporan Keuangan' : 'Financial Reports',
            'items' => [
                ['label' => __('ui.nav.opening_balance'), 'icon' => 'currency', 'active' => request()->routeIs('reports.accounting.opening-balance'), 'href' => route('reports.accounting.opening-balance')],
                ['label' => __('ui.nav.ending_balance'), 'icon' => 'currency', 'active' => request()->routeIs('reports.accounting.ending-balance'), 'href' => route('reports.accounting.ending-balance')],
                ['label' => __('ui.nav.general_ledger'), 'icon' => 'book', 'active' => request()->routeIs('reports.accounting.general-ledger'), 'href' => route('reports.accounting.general-ledger')],
                ['label' => __('ui.nav.cash_flow'), 'icon' => 'chart', 'active' => request()->routeIs('reports.accounting.cash-flow'), 'href' => route('reports.accounting.cash-flow')],
                ['label' => __('ui.nav.profit_and_loss'), 'icon' => 'chart', 'active' => request()->routeIs('reports.accounting.profit-and-loss'), 'href' => route('reports.accounting.profit-and-loss')],
                ['label' => __('ui.nav.balance_sheet'), 'icon' => 'book', 'active' => request()->routeIs('reports.accounting.balance-sheet'), 'href' => route('reports.accounting.balance-sheet')],
            ],
        ],
        [
            'label' => $idLocale ? 'Konsolidasi' : 'Consolidation',
            'items' => [
                ['label' => __('ui.nav.consolidated_balance_sheet'), 'icon' => 'book', 'active' => request()->routeIs('reports.accounting.consolidated-balance-sheet'), 'href' => route('reports.accounting.consolidated-balance-sheet')],
                ['label' => __('ui.nav.consolidated_profit_and_loss'), 'icon' => 'chart', 'active' => request()->routeIs('reports.accounting.consolidated-profit-and-loss'), 'href' => route('reports.accounting.consolidated-profit-and-loss')],
            ],
        ],
    ];
@endphp

<aside class="erp-sidebar flex h-full w-full flex-col">
    <div class="flex-1 space-y-8 overflow-y-auto px-4 py-6">
        @foreach ($navSections as $section)
            <details class="erp-nav-group" @if ($loop->first || in_array(true, array_column($section['items'], 'active'), true)) open @endif>
                <summary>{{ $section['label'] }}</summary>
                <div class="mt-3 space-y-1.5">
                    @foreach ($section['items'] as $item)
                        @if (($item['coming_soon'] ?? false) === true)
                            <div class="flex items-center justify-between rounded-2xl px-3 py-3 text-sm font-medium text-slate-400">
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $iconPaths[$item['icon']] ?? $iconPaths['folder'] }}" />
                                    </svg>
                                    <span>{{ $item['label'] }}</span>
                                </div>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('ui.common.soon') }}</span>
                            </div>
                        @else
                            <a href="{{ $item['href'] }}" @if ($item['active'] ?? false) aria-current="page" @endif
                               class="{{ ($item['active'] ?? false) ? 'bg-blue-600 text-ink' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} flex items-center justify-between rounded-2xl px-3 py-3 text-sm font-semibold transition">
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $iconPaths[$item['icon']] ?? $iconPaths['folder'] }}" />
                                    </svg>
                                    <span>{{ $item['label'] }}</span>
                                </div>
                                @if (($item['active'] ?? false) === true)
                                    <span class="h-2.5 w-2.5 rounded-full bg-ink"></span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            </details>
        @endforeach
    </div>

    <div class="border-t border-slate-200/80 p-4">
        <div class="erp-panel-muted px-4 py-4">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('ui.footer.title') }}</p>
            <p class="mt-2 text-sm font-medium text-slate-700">{{ __('ui.footer.description') }}</p>
        </div>
    </div>
</aside>
