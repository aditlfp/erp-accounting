<?php

namespace App\Http\Requests\Journal;

use Illuminate\Foundation\Http\FormRequest;

class JournalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_trans' => ['nullable', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'cabang_id' => ['required', 'string', 'exists:branches,uuid'],
            'jenis_transaksi' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'debit_rows' => ['required', 'array', 'min:1'],
            'debit_rows.*.chart_account_id' => ['required', 'string', 'exists:chart_accounts,uuid'],
            'debit_rows.*.nominal' => ['required', 'numeric', 'gt:0'],
            'credit_rows' => ['required', 'array', 'min:1'],
            'credit_rows.*.chart_account_id' => ['required', 'string', 'exists:chart_accounts,uuid'],
            'credit_rows.*.nominal' => ['required', 'numeric', 'gt:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'debit_rows' => $this->sanitizeRows($this->input('debit_rows', [])),
            'credit_rows' => $this->sanitizeRows($this->input('credit_rows', [])),
            'no_trans' => filled($this->input('no_trans'))
                ? trim((string) $this->input('no_trans'))
                : null,
        ]);
    }

    private function sanitizeRows(array $rows): array
    {
        return collect($rows)
            ->map(fn ($row) => is_array($row) ? $row : [])
            ->map(function (array $row): array {
                return [
                    'chart_account_id' => isset($row['chart_account_id']) ? trim((string) $row['chart_account_id']) : '',
                    'nominal' => $row['nominal'] ?? null,
                ];
            })
            ->filter(fn (array $row): bool => filled($row['chart_account_id']) || filled($row['nominal']))
            ->values()
            ->all();
    }
}
