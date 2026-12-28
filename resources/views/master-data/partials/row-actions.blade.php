<div class="flex items-center justify-end gap-2">
    <x-button variant="ghost" size="sm" :href="route($routePrefix.'.edit', $uuid)">Edit</x-button>

    <form method="POST" action="{{ route($routePrefix.'.destroy', $uuid) }}" onsubmit="return confirm('Hapus {{ $label }} ini?');">
        @csrf
        @method('DELETE')
        <x-button variant="danger" size="sm" type="submit">Hapus</x-button>
    </form>
</div>
