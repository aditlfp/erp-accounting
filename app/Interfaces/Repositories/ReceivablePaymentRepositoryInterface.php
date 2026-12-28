<?php

namespace App\Interfaces\Repositories;

use App\Models\ReceivablePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ReceivablePaymentRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?ReceivablePayment;

    public function findByUuid(string $uuid): ?ReceivablePayment;

    public function create(array $attributes): ReceivablePayment;

    public function update(ReceivablePayment $receivablePayment, array $attributes): ReceivablePayment;

    public function delete(ReceivablePayment $receivablePayment): bool;

    public function getBySalesInvoiceUuid(string $salesInvoiceUuid): Collection;

    public function getPaymentSummary(array $filters = []): array;
}
