<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input
            label="Code"
            name="code"
            :value="old('code', $item?->code)"
            placeholder="TA-001"
            :error="$errors->first('code')" />
    </div>

    <div>
        <x-input
            label="Name"
            name="name"
            :value="old('name', $item?->name)"
            placeholder="Aset Lancar"
            :error="$errors->first('name')" />
    </div>
    <div class="md:col-span-2">
        <x-textarea
            label="Description"
            name="description"
            rows="4"
            :value="old('description', $item?->description)"
            placeholder="Deskripsi singkat type account"
            :error="$errors->first('description')" />
    </div>
    <div class="md:col-span-2">
        @include('master-data.partials.status-toggle', ['checked' => (bool) old('is_active', $item?->is_active ?? true)])
    </div>
</div>
