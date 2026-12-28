<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-select
            label="Head Office"
            name="head_office_id"
            placeholder="Pilih head office"
            :selected="old('head_office_id', $item?->head_office_id)"
            :options="$headOfficeOptions ?? []"
            :error="$errors->first('head_office_id')" />
    </div>

    <div>
        <x-select
            label="Region"
            name="region_id"
            placeholder="Pilih region"
            :selected="old('region_id', $item?->region_id)"
            :options="$regionOptions ?? []"
            :error="$errors->first('region_id')" />
    </div>

    <div>
        <x-input
            label="Code"
            name="code"
            :value="old('code', $item?->code)"
            placeholder="BR-001"
            :error="$errors->first('code')" />
    </div>

    <div>
        <x-input
            label="Name"
            name="name"
            :value="old('name', $item?->name)"
            placeholder="Cabang Bandung"
            :error="$errors->first('name')" />
    </div>

    <div>
        <x-input
            label="Phone"
            name="phone"
            :value="old('phone', $item?->phone)"
            placeholder="0221234567"
            :error="$errors->first('phone')" />
    </div>

    <div>
        <x-input
            label="Email"
            name="email"
            type="email"
            :value="old('email', $item?->email)"
            placeholder="branch@company.com"
            :error="$errors->first('email')" />
    </div>

    <div class="md:col-span-2">
        <x-textarea
            label="Address"
            name="address"
            rows="4"
            :value="old('address', $item?->address)"
            placeholder="Alamat branch"
            :error="$errors->first('address')" />
    </div>

    <div class="md:col-span-2">
        @include('master-data.partials.status-toggle', ['checked' => (bool) old('is_active', $item?->is_active ?? true)])
    </div>
</div>
