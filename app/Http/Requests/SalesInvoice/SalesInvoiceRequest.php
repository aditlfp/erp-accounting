<?php

namespace App\Http\Requests\SalesInvoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SalesInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'invoice_no' => ['required', 'string', 'max:50'],
            'customer_id' => ['required', 'string', 'exists:customers,uuid'],
            'cabang_id' => ['required', 'string', 'exists:branches,uuid'],
            'tanggal' => ['required', 'date'],
            'jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal'],
            'invoice_note' => ['nullable', 'string'],
            'item_rows' => ['required', 'array', 'min:1'],
            'item_rows.*.item_name' => ['nullable', 'string', 'max:150'],
            'item_rows.*.description' => ['nullable', 'string', 'max:500'],
            'item_rows.*.amount' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->input('item_rows', []) as $index => $row) {
                $itemName = trim((string) ($row['item_name'] ?? ''));
                $description = trim((string) ($row['description'] ?? ''));

                if ($itemName === '' && $description === '') {
                    $validator->errors()->add(
                        "item_rows.{$index}.item_name",
                        'Nama item atau deskripsi wajib diisi pada setiap baris invoice.',
                    );
                }
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'invoice_no' => trim((string) $this->input('invoice_no')),
            'invoice_note' => filled($this->input('invoice_note'))
                ? trim((string) $this->input('invoice_note'))
                : null,
            'item_rows' => $this->sanitizeRows($this->input('item_rows', [])),
        ]);
    }

    private function sanitizeRows(array $rows): array
    {
        return collect($rows)
            ->map(fn ($row) => is_array($row) ? $row : [])
            ->map(function (array $row): array {
                return [
                    'item_name' => trim((string) ($row['item_name'] ?? '')),
                    'description' => trim((string) ($row['description'] ?? '')),
                    'amount' => $row['amount'] ?? null,
                ];
            })
            ->filter(fn (array $row): bool => filled($row['item_name']) || filled($row['description']) || filled($row['amount']))
            ->values()
            ->all();
    }
}
