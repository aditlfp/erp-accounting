<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\SupplierRequest;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierService $supplierService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->supplierService->getAllPaginated($this->filters($request)),
            'title' => 'Supplier',
            'description' => 'Kelola data pemasok agar proses pembelian dan hutang berjalan rapi.',
            'moduleName' => 'Supplier',
            'moduleNamePlural' => 'Suppliers',
            'routePrefix' => 'master-data.suppliers',
            'tableHeaders' => ['Code', 'Name', 'Phone', 'Email', 'Status', 'Actions'],
            'rowPartial' => 'master-data.suppliers.partials.row',
            'searchPlaceholder' => 'Cari code, nama, email, atau telepon supplier',
            'emptyStateTitle' => 'Belum ada supplier',
            'emptyStateDescription' => 'Tambahkan supplier pertama untuk mulai mengelola pembelian.',
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Supplier',
            'description' => 'Lengkapi data supplier baru agar siap dipakai pada transaksi pembelian.',
            'moduleName' => 'Supplier',
            'routePrefix' => 'master-data.suppliers',
            'fieldsPartial' => 'master-data.suppliers.partials.fields',
            'formAction' => route('master-data.suppliers.store'),
            'formMethod' => 'POST',
            'item' => null,
        ]);
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        $this->supplierService->create($request->validated());

        return redirect()
            ->route('master-data.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(string $supplier): View
    {
        $item = $this->supplierService->findByUuid($supplier);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Supplier',
            'description' => 'Perbarui data supplier agar tetap sinkron dengan operasional pembelian.',
            'moduleName' => 'Supplier',
            'routePrefix' => 'master-data.suppliers',
            'fieldsPartial' => 'master-data.suppliers.partials.fields',
            'formAction' => route('master-data.suppliers.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
        ]);
    }

    public function update(SupplierRequest $request, string $supplier): RedirectResponse
    {
        $this->supplierService->update($supplier, $request->validated());

        return redirect()
            ->route('master-data.suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(string $supplier): RedirectResponse
    {
        $this->supplierService->delete($supplier);

        return redirect()
            ->route('master-data.suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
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
