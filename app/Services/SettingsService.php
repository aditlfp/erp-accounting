<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingsService
{
    public function all(): array
    {
        $stored = $this->storedSettings();

        return array_replace_recursive($this->defaults(), $stored);
    }

    public function update(array $attributes, ?UploadedFile $logoFile = null): void
    {
        $current = $this->all();
        $companyInfo = [
            'company_name' => (string) ($attributes['company_name'] ?? ''),
            'address' => (string) ($attributes['address'] ?? ''),
            'phone' => (string) ($attributes['phone'] ?? ''),
            'email' => (string) ($attributes['email'] ?? ''),
            'city' => (string) ($attributes['city'] ?? ''),
            'logo_path' => $current['company_info']['logo_path'] ?? null,
        ];

        if ($logoFile !== null) {
            $this->deleteLogo($companyInfo['logo_path']);
            $companyInfo['logo_path'] = $logoFile->store('settings', 'public');
        } elseif (($attributes['remove_logo'] ?? false) === true) {
            $this->deleteLogo($companyInfo['logo_path']);
            $companyInfo['logo_path'] = null;
        }

        $this->put('company_info', $companyInfo);
        $this->put('defaults', [
            'head_office_uuid' => $attributes['default_head_office_uuid'] ?? null,
            'branch_uuid' => $attributes['default_branch_uuid'] ?? null,
        ]);
        $this->put('export_settings', [
            'format' => $attributes['export_default_format'] ?? 'pdf',
            'include_logo' => (bool) ($attributes['export_include_logo'] ?? false),
        ]);
        $this->put('theme_settings', [
            'primary_color' => $attributes['theme_primary_color'] ?? 'blue',
            'sidebar_compact' => (bool) ($attributes['theme_sidebar_compact'] ?? false),
        ]);
        $this->put('feature_toggles', [
            'receivable_enabled' => (bool) ($attributes['feature_receivable_enabled'] ?? false),
            'payable_enabled' => (bool) ($attributes['feature_payable_enabled'] ?? false),
            'journal_print_enabled' => (bool) ($attributes['feature_journal_print_enabled'] ?? false),
        ]);
    }

    private function put(string $key, array $value): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => json_encode($value, JSON_THROW_ON_ERROR)]
        );
    }

    private function storedSettings(): array
    {
        return Setting::query()
            ->pluck('value', 'key')
            ->map(fn (?string $value) => $this->decodeValue($value))
            ->all();
    }

    private function decodeValue(?string $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        try {
            $decoded = json_decode($value, true, flags: JSON_THROW_ON_ERROR);

            return is_array($decoded) ? $decoded : [];
        } catch (\JsonException) {
            return [];
        }
    }

    private function defaults(): array
    {
        return [
            'company_info' => [
                'company_name' => '',
                'address' => '',
                'phone' => '',
                'email' => '',
                'city' => '',
                'logo_path' => null,
            ],
            'defaults' => [
                'head_office_uuid' => null,
                'branch_uuid' => null,
            ],
            'export_settings' => [
                'format' => 'pdf',
                'include_logo' => true,
            ],
            'theme_settings' => [
                'primary_color' => 'blue',
                'sidebar_compact' => false,
            ],
            'feature_toggles' => [
                'receivable_enabled' => true,
                'payable_enabled' => true,
                'journal_print_enabled' => true,
            ],
        ];
    }

    private function deleteLogo(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
