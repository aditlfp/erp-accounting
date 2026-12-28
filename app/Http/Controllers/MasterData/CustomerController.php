<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\CustomerRequest;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        private readonly CustomerService $customerService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->customerService->getAllPaginated($this->filters($request)),
            'title' => 'Customer',
            'description' => 'Kelola data pelanggan untuk mendukung proses penjualan dan piutang.',
            'moduleName' => 'Customer',
            'moduleNamePlural' => 'Customers',
            'routePrefix' => 'master-data.customers',
            'tableHeaders' => ['Code', 'Name', 'Phone', 'Email', 'Status', 'Actions'],
            'rowPartial' => 'master-data.customers.partials.row',
            'searchPlaceholder' => 'Cari code, nama, email, atau telepon customer',
            'emptyStateTitle' => 'Belum ada customer',
            'emptyStateDescription' => 'Tambahkan customer pertama untuk mulai mengelola data penjualan.',
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Customer',
            'description' => 'Lengkapi data customer baru agar siap digunakan di transaksi.',
            'moduleName' => 'Customer',
            'routePrefix' => 'master-data.customers',
            'fieldsPartial' => 'master-data.customers.partials.fields',
            'formAction' => route('master-data.customers.store'),
            'formMethod' => 'POST',
            'item' => null,
        ]);
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        $this->customerService->create($request->validated());

        return redirect()
            ->route('master-data.customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit(string $customer): View
    {
        $item = $this->customerService->findByUuid($customer);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Customer',
            'description' => 'Perbarui data customer agar tetap akurat dan siap dipakai.',
            'moduleName' => 'Customer',
            'routePrefix' => 'master-data.customers',
            'fieldsPartial' => 'master-data.customers.partials.fields',
            'formAction' => route('master-data.customers.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
        ]);
    }

    public function update(CustomerRequest $request, string $customer): RedirectResponse
    {
        $this->customerService->update($customer, $request->validated());

        return redirect()
            ->route('master-data.customers.index')
            ->with('success', 'Customer berhasil diperbarui.');
    }

    public function destroy(string $customer): RedirectResponse
    {
        $this->customerService->delete($customer);

        return redirect()
            ->route('master-data.customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'is_active' => $this->mapStatusFilter($request),
        ], fn ($value) => $value !== null && $value !== '');
    }

    private function mapStatusFilter(Request $request): ?bool
    {
        return match ($request->string('status')->toString()) {
            'active' => true,
            'inactive' => false,
            default => null,
        };
    }
}
