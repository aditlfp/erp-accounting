<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input
            label="Name"
            name="name"
            :value="old('name', $item?->name)"
            placeholder="Nama User"
            :error="$errors->first('name')" />
    </div>

    <div>
        <x-input
            label="Username"
            name="username"
            :value="old('username', $item?->username)"
            placeholder="username.erp"
            :error="$errors->first('username')" />
    </div>

    <div class="md:col-span-2">
        <x-input
            label="Email"
            name="email"
            type="email"
            :value="old('email', $item?->email)"
            placeholder="user@company.com"
            :error="$errors->first('email')" />
    </div>

    <div>
        <x-input
            label="{{ filled($item?->uuid) ? 'Password Baru' : 'Password' }}"
            name="password"
            type="password"
            placeholder="{{ filled($item?->uuid) ? 'Kosongkan jika tidak diubah' : 'Masukkan password' }}"
            :error="$errors->first('password')" />
    </div>

    <div>
        <x-input
            label="Konfirmasi Password"
            name="password_confirmation"
            type="password"
            placeholder="Ulangi password"
            :error="$errors->first('password_confirmation')" />
    </div>

    <div class="md:col-span-2">
        @include('master-data.partials.status-toggle', ['checked' => (bool) old('is_active', $item?->is_active ?? true)])
    </div>
</div>
