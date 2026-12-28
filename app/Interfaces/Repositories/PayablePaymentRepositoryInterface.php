<?php

namespace App\Interfaces\Repositories;

use App\Models\PayablePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PayablePaymentRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?PayablePayment;

    public function findByUuid(string $uuid): ?PayablePayment;

    public function create(array $attributes): PayablePayment;

    public function update(PayablePayment $payablePayment, array $attributes): PayablePayment;

    public function delete(PayablePayment $payablePayment): bool;

    public function getByPurchaseInvoiceUuid(string $purchaseInvoiceUuid): Collection;

    public function getPaymentSummary(array $filters = []): array;
}
