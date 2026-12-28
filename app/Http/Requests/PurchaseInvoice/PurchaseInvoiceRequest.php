<?php

namespace App\Http\Requests\PurchaseInvoice;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'invoice_no' => ['required', 'string', 'max:50'],
            'supplier_id' => ['required', 'string', 'exists:suppliers,uuid'],
            'cabang_id' => ['required', 'string', 'exists:branches,uuid'],
            'tanggal' => ['required', 'date'],
            'jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal'],
            'total' => ['required', 'numeric', 'gt:0'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'invoice_no' => trim((string) $this->input('invoice_no')),
            'supplier_id' => trim((string) $this->input('supplier_id')),
            'cabang_id' => trim((string) $this->input('cabang_id')),
            'keterangan' => filled($this->input('keterangan'))
                ? trim((string) $this->input('keterangan'))
                : null,
        ]);
    }
}
