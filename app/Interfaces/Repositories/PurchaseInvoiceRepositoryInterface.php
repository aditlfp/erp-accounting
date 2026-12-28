<?php

namespace App\Interfaces\Repositories;

use App\Models\PurchaseInvoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PurchaseInvoiceRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?PurchaseInvoice;

    public function findByUuid(string $uuid): ?PurchaseInvoice;

    public function findByInvoiceNo(string $invoiceNo): ?PurchaseInvoice;

    public function create(array $attributes): PurchaseInvoice;

    public function update(PurchaseInvoice $purchaseInvoice, array $attributes): PurchaseInvoice;

    public function delete(PurchaseInvoice $purchaseInvoice): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findUnpaid(array $filters = []): Collection;

    public function getOutstandingSummary(array $filters = []): array;

    public function getAgingData(array $filters = []): array;

    public function invoiceNoExists(string $invoiceNo, ?string $exceptUuid = null): bool;
}
