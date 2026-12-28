<form method="GET" action="{{ $action }}">
    <x-filter-bar>
        <x-input
            label="Period (YYYY-MM)"
            name="period"
            type="month"
            :value="request('period')" />

        <x-input
            label="Date From"
            name="date_from"
            type="date"
            :value="request('date_from', $period['from']->format('Y-m-d'))" />

        <x-input
            label="Date To"
            name="date_to"
            type="date"
            :value="request('date_to', $period['to']->format('Y-m-d'))" />

        <x-select
            label="Branch"
            name="cabang_id"
            placeholder="All branch"
            :selected="request('cabang_id')"
            :options="$branchOptions" />

        @if ($reportKey === 'general-ledger')
            <x-select
                label="Account"
                name="chart_account_id"
                placeholder="All accounts"
                :selected="request('chart_account_id')"
                :options="$chartAccountOptions" />
        @endif

        <x-slot name="actions">
            <x-button variant="secondary" :href="$action">Reset</x-button>
            <x-button type="submit">Apply</x-button>
        </x-slot>
    </x-filter-bar>
</form>
