<tr>
    <td class="px-4 py-4 font-semibold text-blue-700">{{ $item->kd_account }}</td>
    <td class="px-4 py-4 text-slate-900">{{ $item->nm_account }}</td>
    <td class="px-4 py-4 text-slate-600">{{ $item->typeAccount?->name ?? '-' }}</td>
    <td class="px-4 py-4 text-slate-600">{{ $item->currency }}</td>
    <td class="px-4 py-4 text-slate-600">{{ ucfirst($item->saldo_normal) }}</td>
    <td class="px-4 py-4 text-slate-600">Level {{ $item->level }}</td>
    <td class="px-4 py-4">@include('master-data.partials.status-badge', ['active' => $item->is_active])</td>
    <td class="px-4 py-4">
        @include('master-data.partials.row-actions', ['routePrefix' => $routePrefix, 'uuid' => $item->uuid, 'label' => $moduleName])
    </td>
</tr>
