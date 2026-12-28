<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input
            label="Code"
            name="code"
            :value="old('code', $item?->code)"
            placeholder="CUS-001"
            :error="$errors->first('code')" />
    </div>

    <div>
        <x-input
            label="Name"
            name="name"
            :value="old('name', $item?->name)"
            placeholder="PT Pelanggan Abadi"
            :error="$errors->first('name')" />
    </div>

    <div>
        <x-input
            label="Phone"
            name="phone"
            :value="old('phone', $item?->phone)"
            placeholder="08123456789"
            :error="$errors->first('phone')" />
    </div>

    <div>
        <x-input
            label="Email"
            name="email"
            type="email"
            :value="old('email', $item?->email)"
            placeholder="customer@company.com"
            :error="$errors->first('email')" />
    </div>

    <div class="md:col-span-2">
        <x-textarea
            label="Address"
            name="address"
            rows="4"
            :value="old('address', $item?->address)"
            placeholder="Alamat customer"
            :error="$errors->first('address')" />
    </div>

    <div class="md:col-span-2">
        @include('master-data.partials.status-toggle', ['checked' => (bool) old('is_active', $item?->is_active ?? true)])
    </div>
</div>
