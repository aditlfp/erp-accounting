<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">Activity Logs</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="Audit Trail"
            title="Activity Logs"
            description="Pantau aktivitas pengguna dan aksi penting accounting secara terpusat.">
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        <form method="GET" action="{{ route('activity-logs.index') }}">
            <x-filter-bar>
                <div>
                    <x-input
                        name="search"
                        label="Search"
                        placeholder="User, module, action, ref, IP..."
                        :value="request('search')" />
                </div>

                <div>
                    <x-input
                        name="date_from"
                        type="date"
                        label="Date From"
                        :value="request('date_from')" />
                </div>

                <div>
                    <x-input
                        name="date_to"
                        type="date"
                        label="Date To"
                        :value="request('date_to')" />
                </div>

                <div>
                    <x-select
                        name="action"
                        label="Action"
                        placeholder="All Actions"
                        :options="$actionOptions"
                        :selected="request('action')" />
                </div>

                <div>
                    <x-select
                        name="branch_id"
                        label="Branch"
                        placeholder="All Branches"
                        :options="$branchOptions"
                        :selected="request('branch_id')" />
                </div>

                <x-slot name="actions">
                    <x-button variant="secondary" :href="route('activity-logs.index')">Reset</x-button>
                    <x-button type="submit">Apply Filter</x-button>
                </x-slot>
            </x-filter-bar>
        </form>

        <x-card title="Activity Log List" description="Date/time, user, module, action, related data, branch, and optional IP metadata.">
            @if ($records->count() > 0)
                <x-table :headers="['Date/Time', 'User', 'Module', 'Action', 'Related Data', 'Branch', 'IP Address']">
                    @foreach ($records as $log)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                {{ optional($log->created_at)->format('d M Y H:i:s') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-700">
                                {{ $log->user?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                {{ str($log->module)->replace('_', ' ')->title() }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $variant = match ($log->action) {
                                        'create' => 'success',
                                        'update' => 'info',
                                        'delete' => 'danger',
                                        'payment', 'closing' => 'warning',
                                        'login' => 'default',
                                        default => 'default',
                                    };
                                @endphp
                                <x-badge :variant="$variant">{{ str($log->action)->replace('_', ' ')->title() }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                <div class="space-y-1">
                                    <p>{{ $log->description ?: '-' }}</p>
                                    @if ($log->reference_type || $log->reference_id)
                                        <p class="text-xs text-slate-500">
                                            Ref: {{ $log->reference_type ?? '-' }} / {{ $log->reference_id ?? '-' }}
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                {{ $log->branch?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state
                    title="Belum ada activity log"
                    description="Log aktivitas akan tampil setelah ada aksi create/update/delete/payment/closing/login atau aksi accounting penting.">
                </x-empty-state>
            @endif
        </x-card>

        <x-pagination :paginator="$records" />
    </div>
</x-app-layout>
