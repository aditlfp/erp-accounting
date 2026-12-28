<?php

namespace App\Interfaces\Repositories;

use App\Models\SalesInvoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface SalesInvoiceRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?SalesInvoice;

    public function findByUuid(string $uuid): ?SalesInvoice;

    public function findByInvoiceNo(string $invoiceNo): ?SalesInvoice;

    public function create(array $attributes): SalesInvoice;

    public function update(SalesInvoice $salesInvoice, array $attributes): SalesInvoice;

    public function delete(SalesInvoice $salesInvoice): bool;

    public function getForSelect(?string $search = null): Collection;

    public function findUnpaid(array $filters = []): Collection;

    public function getOutstandingSummary(array $filters = []): array;

    public function getAgingData(array $filters = []): array;

    public function invoiceNoExists(string $invoiceNo, ?string $exceptUuid = null): bool;
}
