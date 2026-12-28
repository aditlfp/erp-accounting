<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input
            label="KD Account"
            name="kd_account"
            :value="old('kd_account', $item?->kd_account)"
            placeholder="1-10000"
            :readonly="filled($item?->uuid)"
            :error="$errors->first('kd_account')" />
        @if (filled($item?->uuid))
            <p class="mt-2 text-sm text-slate-500">KD account dikunci setelah akun dibuat.</p>
        @endif
    </div>

    <div>
        <x-input
            label="Nama Account"
            name="nm_account"
            :value="old('nm_account', $item?->nm_account)"
            placeholder="Kas Besar"
            :error="$errors->first('nm_account')" />
    </div>

    <div>
        <x-select
            label="Type Account"
            name="type_account_id"
            placeholder="Pilih type account"
            :selected="old('type_account_id', $item?->type_account_id)"
            :options="$typeAccountOptions ?? []"
            :error="$errors->first('type_account_id')" />
    </div>

    <div>
        <x-input
            label="Currency"
            name="currency"
            :value="old('currency', $item?->currency ?? 'IDR')"
            placeholder="IDR"
            :error="$errors->first('currency')" />
    </div>

    <div>
        <x-select
            label="Saldo Normal"
            name="saldo_normal"
            placeholder="Pilih saldo normal"
            :selected="old('saldo_normal', $item?->saldo_normal)"
            :options="[
                'debit' => 'Debit',
                'kredit' => 'Kredit',
            ]"
            :error="$errors->first('saldo_normal')" />
    </div>

    <div>
        <x-input
            label="Level"
            name="level"
            type="number"
            min="1"
            max="9"
            :value="old('level', $item?->level ?? 1)"
            :error="$errors->first('level')" />
    </div>

    <div class="md:col-span-2">
        <x-textarea
            label="Keterangan"
            name="keterangan"
            rows="4"
            :value="old('keterangan', $item?->keterangan)"
            placeholder="Keterangan akun"
            :error="$errors->first('keterangan')" />
    </div>

    <div class="md:col-span-2">
        @include('master-data.partials.status-toggle', ['checked' => (bool) old('is_active', $item?->is_active ?? true)])
    </div>
</div>
