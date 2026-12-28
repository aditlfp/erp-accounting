<x-app-layout>
    <x-slot name="breadcrumbs">
        <span class="font-medium text-slate-400">ERP</span>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m9 5 7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-600">{{ __('Settings') }}</span>
    </x-slot>

    <x-slot name="header">
        <x-page-header
            eyebrow="System Configuration"
            title="Settings"
            description="Kelola pengaturan perusahaan, default operasional, export, tema, dan feature toggle sederhana.">
        </x-page-header>
    </x-slot>

    <div class="space-y-6 pb-12">
        @include('master-data.partials.validation-summary')

        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <x-card title="Company Info" description="Informasi utama perusahaan untuk kebutuhan tampilan dan dokumen export.">
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <x-input
                            name="company_name"
                            :label="__('Company Name')"
                            required
                            :value="old('company_name', data_get($settings, 'company_info.company_name'))"
                            :error="$errors->first('company_name')" />
                    </div>

                    <div class="md:col-span-2">
                        <x-textarea
                            name="address"
                            :label="__('Address')"
                            rows="3"
                            :value="old('address', data_get($settings, 'company_info.address'))"
                            :error="$errors->first('address')" />
                    </div>

                    <div>
                        <x-input
                            name="phone"
                            :label="__('Phone')"
                            :value="old('phone', data_get($settings, 'company_info.phone'))"
                            :error="$errors->first('phone')" />
                    </div>

                    <div>
                        <x-input
                            name="email"
                            type="email"
                            :label="__('Email')"
                            :value="old('email', data_get($settings, 'company_info.email'))"
                            :error="$errors->first('email')" />
                    </div>

                    <div>
                        <x-input
                            name="city"
                            :label="__('City')"
                            :value="old('city', data_get($settings, 'company_info.city'))"
                            :error="$errors->first('city')" />
                    </div>

                    <div>
                        <x-input
                            name="logo"
                            type="file"
                            :label="__('Logo')"
                            accept="image/*"
                            :error="$errors->first('logo')" />
                        @php($logoPath = data_get($settings, 'company_info.logo_path'))
                        @if ($logoPath)
                            <div class="mt-3 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <img src="{{ Storage::disk('public')->url($logoPath) }}" alt="Company Logo" class="h-12 w-auto rounded-lg border border-slate-200 bg-surface p-1">
                                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>{{ __('Hapus logo saat simpan') }}</span>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </x-card>

            <x-card title="Default Head Office & Branch" description="Pengaturan default untuk pemilihan unit operasional.">
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <x-select
                            name="default_head_office_uuid"
                            :label="__('Default Head Office')"
                            :options="$headOfficeOptions"
                            :placeholder="__('Pilih Head Office')"
                            :selected="old('default_head_office_uuid', data_get($settings, 'defaults.head_office_uuid'))"
                            :error="$errors->first('default_head_office_uuid')" />
                    </div>

                    <div>
                        <x-select
                            name="default_branch_uuid"
                            :label="__('Default Branch')"
                            :options="$branchOptions"
                            :placeholder="__('Pilih Branch')"
                            :selected="old('default_branch_uuid', data_get($settings, 'defaults.branch_uuid'))"
                            :error="$errors->first('default_branch_uuid')" />
                    </div>
                </div>
            </x-card>

            <x-card title="Export Settings" description="Pengaturan default untuk format export dokumen laporan.">
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <x-select
                            name="export_default_format"
                            :label="__('Default Export Format')"
                            :options="['pdf' => 'PDF', 'xlsx' => 'Excel (XLSX)']"
                            :selected="old('export_default_format', data_get($settings, 'export_settings.format'))"
                            :error="$errors->first('export_default_format')" />
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                            <input
                                type="checkbox"
                                name="export_include_logo"
                                value="1"
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                @checked(old('export_include_logo', data_get($settings, 'export_settings.include_logo')))>
                            <span>{{ __('Sertakan logo perusahaan saat export') }}</span>
                        </label>
                    </div>
                </div>
            </x-card>

            <x-card title="Theme Settings" description="Pengaturan tema sederhana untuk preferensi tampilan internal.">
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <x-select
                            name="theme_primary_color"
                            :label="__('Primary Color')"
                            :options="['blue' => 'Blue', 'slate' => 'Slate', 'emerald' => 'Emerald']"
                            :selected="old('theme_primary_color', data_get($settings, 'theme_settings.primary_color'))"
                            :error="$errors->first('theme_primary_color')" />
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                            <input
                                type="checkbox"
                                name="theme_sidebar_compact"
                                value="1"
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                @checked(old('theme_sidebar_compact', data_get($settings, 'theme_settings.sidebar_compact')))>
                            <span>{{ __('Gunakan sidebar compact') }}</span>
                        </label>
                    </div>
                </div>
            </x-card>

            <x-card title="Feature Toggle" description="Konfigurasi on/off ringan untuk fitur utama MVP.">
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input
                            type="checkbox"
                            name="feature_receivable_enabled"
                            value="1"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            @checked(old('feature_receivable_enabled', data_get($settings, 'feature_toggles.receivable_enabled')))>
                        <span>{{ __('Receivable module enabled') }}</span>
                    </label>

                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input
                            type="checkbox"
                            name="feature_payable_enabled"
                            value="1"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            @checked(old('feature_payable_enabled', data_get($settings, 'feature_toggles.payable_enabled')))>
                        <span>{{ __('Payable module enabled') }}</span>
                    </label>

                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input
                            type="checkbox"
                            name="feature_journal_print_enabled"
                            value="1"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            @checked(old('feature_journal_print_enabled', data_get($settings, 'feature_toggles.journal_print_enabled')))>
                        <span>{{ __('Journal print enabled') }}</span>
                    </label>
                </div>
            </x-card>

            <div class="flex justify-end">
                <x-button type="submit">{{ __('Simpan Pengaturan') }}</x-button>
            </div>
        </form>
    </div>
</x-app-layout>
