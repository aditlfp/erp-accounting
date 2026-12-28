<tr>
    <td class="px-4 py-4 font-semibold text-slate-900">{{ $item->code }}</td>
    <td class="px-4 py-4 text-slate-700">{{ $item->name }}</td>
    <td class="px-4 py-4 text-slate-600">{{ $item->headOffice?->name ?? '-' }}</td>
    <td class="px-4 py-4 text-slate-600">{{ $item->region?->name ?? '-' }}</td>
    <td class="px-4 py-4 text-slate-600">{{ $item->phone ?: '-' }}</td>
    <td class="px-4 py-4">@include('master-data.partials.status-badge', ['active' => $item->is_active])</td>
    <td class="px-4 py-4">
        @include('master-data.partials.row-actions', ['routePrefix' => $routePrefix, 'uuid' => $item->uuid, 'label' => $moduleName])
    </td>
</tr>
