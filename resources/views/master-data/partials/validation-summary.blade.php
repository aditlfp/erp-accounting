@if ($errors->any())
    <x-alert variant="danger" title="Periksa kembali input Anda">
        <ul class="space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
