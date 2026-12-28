<?php

namespace App\Http\Requests\PayablePayment;

use App\Interfaces\Repositories\PurchaseInvoiceRepositoryInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PayablePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'string', 'exists:suppliers,uuid'],
            'purchase_invoice_id' => ['required', 'string', 'exists:purchase_invoices,uuid'],
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'metode_pembayaran' => ['required', 'string', 'max:100'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $invoiceId = $this->input('purchase_invoice_id');
            $supplierId = $this->input('supplier_id');

            if (! filled($invoiceId) || ! filled($supplierId)) {
                return;
            }

            $purchaseInvoice = app(PurchaseInvoiceRepositoryInterface::class)->findByUuid((string) $invoiceId);

            if (! $purchaseInvoice) {
                return;
            }

            if ($purchaseInvoice->supplier_id !== $supplierId) {
                $validator->errors()->add('purchase_invoice_id', 'Invoice yang dipilih tidak sesuai dengan supplier.');
            }

            if ((float) $purchaseInvoice->remaining_amount <= 0) {
                $validator->errors()->add('purchase_invoice_id', 'Invoice yang dipilih sudah lunas.');
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'supplier_id' => trim((string) $this->input('supplier_id')),
            'purchase_invoice_id' => trim((string) $this->input('purchase_invoice_id')),
            'metode_pembayaran' => trim((string) $this->input('metode_pembayaran')),
            'reference_no' => filled($this->input('reference_no'))
                ? trim((string) $this->input('reference_no'))
                : null,
            'keterangan' => filled($this->input('keterangan'))
                ? trim((string) $this->input('keterangan'))
                : null,
        ]);
    }
}
