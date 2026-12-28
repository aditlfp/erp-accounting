<form method="GET" action="{{ $action }}">
    <x-filter-bar>
        <x-input
            label="Date"
            name="date"
            type="date"
            :value="request('date', $asOfDate->format('Y-m-d'))" />

        <x-select
            label="Branch"
            name="cabang_id"
            placeholder="All branch"
            :selected="request('cabang_id')"
            :options="$branchOptions" />

        <x-select
            label="Customer"
            name="customer_id"
            placeholder="All customer"
            :selected="request('customer_id')"
            :options="$customerOptions" />

        <x-slot name="actions">
            <x-button variant="secondary" :href="$action">Reset</x-button>
            <x-button type="submit">Apply</x-button>
        </x-slot>
    </x-filter-bar>
</form>
