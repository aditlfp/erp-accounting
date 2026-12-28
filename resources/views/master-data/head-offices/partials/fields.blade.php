<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input
            label="Code"
            name="code"
            :value="old('code', $item?->code)"
            placeholder="HO-001"
            :error="$errors->first('code')" />
    </div>

    <div>
        <x-input
            label="Name"
            name="name"
            :value="old('name', $item?->name)"
            placeholder="Kantor Pusat Jakarta"
            :error="$errors->first('name')" />
    </div>

    <div>
        <x-input
            label="City"
            name="city"
            :value="old('city', $item?->city)"
            placeholder="Jakarta"
            :error="$errors->first('city')" />
    </div>

    <div>
        <x-input
            label="Phone"
            name="phone"
            :value="old('phone', $item?->phone)"
            placeholder="0211234567"
            :error="$errors->first('phone')" />
    </div>

    <div class="md:col-span-2">
        <x-input
            label="Email"
            name="email"
            type="email"
            :value="old('email', $item?->email)"
            placeholder="ho@company.com"
            :error="$errors->first('email')" />
    </div>

    <div class="md:col-span-2">
        <x-textarea
            label="Address"
            name="address"
            rows="4"
            :value="old('address', $item?->address)"
            placeholder="Alamat head office"
            :error="$errors->first('address')" />
    </div>

    <div class="md:col-span-2">
        @include('master-data.partials.status-toggle', ['checked' => (bool) old('is_active', $item?->is_active ?? true)])
    </div>
</div>
