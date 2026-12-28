<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],

            'default_head_office_uuid' => ['nullable', 'uuid', Rule::exists('head_offices', 'uuid')],
            'default_branch_uuid' => ['nullable', 'uuid', Rule::exists('branches', 'uuid')],

            'export_default_format' => ['required', Rule::in(['pdf', 'xlsx'])],
            'export_include_logo' => ['nullable', 'boolean'],

            'theme_primary_color' => ['required', Rule::in(['blue', 'slate', 'emerald'])],
            'theme_sidebar_compact' => ['nullable', 'boolean'],

            'feature_receivable_enabled' => ['nullable', 'boolean'],
            'feature_payable_enabled' => ['nullable', 'boolean'],
            'feature_journal_print_enabled' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'remove_logo' => $this->boolean('remove_logo'),
            'export_include_logo' => $this->boolean('export_include_logo'),
            'theme_sidebar_compact' => $this->boolean('theme_sidebar_compact'),
            'feature_receivable_enabled' => $this->boolean('feature_receivable_enabled'),
            'feature_payable_enabled' => $this->boolean('feature_payable_enabled'),
            'feature_journal_print_enabled' => $this->boolean('feature_journal_print_enabled'),
        ]);
    }
}
