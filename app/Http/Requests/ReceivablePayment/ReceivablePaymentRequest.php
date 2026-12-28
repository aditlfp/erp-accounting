<?php

namespace App\Http\Requests\ReceivablePayment;

use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReceivablePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'string', 'exists:customers,uuid'],
            'sales_invoice_id' => ['required', 'string', 'exists:sales_invoices,uuid'],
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
            $invoiceId = $this->input('sales_invoice_id');
            $customerId = $this->input('customer_id');

            if (! filled($invoiceId) || ! filled($customerId)) {
                return;
            }

            $salesInvoice = app(SalesInvoiceRepositoryInterface::class)->findByUuid((string) $invoiceId);

            if (! $salesInvoice) {
                return;
            }

            if ($salesInvoice->customer_id !== $customerId) {
                $validator->errors()->add('sales_invoice_id', 'Invoice yang dipilih tidak sesuai dengan customer.');
            }

            if ((float) $salesInvoice->remaining_amount <= 0) {
                $validator->errors()->add('sales_invoice_id', 'Invoice yang dipilih sudah lunas.');
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_id' => trim((string) $this->input('customer_id')),
            'sales_invoice_id' => trim((string) $this->input('sales_invoice_id')),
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
