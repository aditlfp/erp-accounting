<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\HeadOfficeRequest;
use App\Services\HeadOfficeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeadOfficeController extends Controller
{
    public function __construct(
        private readonly HeadOfficeService $headOfficeService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->headOfficeService->getAllPaginated($this->filters($request)),
            'title' => 'Head Office',
            'description' => 'Kelola kantor pusat sebagai referensi struktur organisasi dan cabang.',
            'moduleName' => 'Head Office',
            'moduleNamePlural' => 'Head Offices',
            'routePrefix' => 'master-data.head-offices',
            'tableHeaders' => ['Code', 'Name', 'City', 'Phone', 'Email', 'Status', 'Actions'],
            'rowPartial' => 'master-data.head-offices.partials.row',
            'searchPlaceholder' => 'Cari code, nama, city, email, atau telepon head office',
            'emptyStateTitle' => 'Belum ada head office',
            'emptyStateDescription' => 'Tambahkan data kantor pusat sebelum membuat cabang.',
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Head Office',
            'description' => 'Buat data kantor pusat baru untuk struktur organisasi perusahaan.',
            'moduleName' => 'Head Office',
            'routePrefix' => 'master-data.head-offices',
            'fieldsPartial' => 'master-data.head-offices.partials.fields',
            'formAction' => route('master-data.head-offices.store'),
            'formMethod' => 'POST',
            'item' => null,
        ]);
    }

    public function store(HeadOfficeRequest $request): RedirectResponse
    {
        $this->headOfficeService->create($request->validated());

        return redirect()
            ->route('master-data.head-offices.index')
            ->with('success', 'Head office berhasil ditambahkan.');
    }

    public function edit(string $head_office): View
    {
        $item = $this->headOfficeService->findByUuid($head_office);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Head Office',
            'description' => 'Perbarui data kantor pusat agar tetap konsisten di seluruh cabang.',
            'moduleName' => 'Head Office',
            'routePrefix' => 'master-data.head-offices',
            'fieldsPartial' => 'master-data.head-offices.partials.fields',
            'formAction' => route('master-data.head-offices.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
        ]);
    }

    public function update(HeadOfficeRequest $request, string $head_office): RedirectResponse
    {
        $this->headOfficeService->update($head_office, $request->validated());

        return redirect()
            ->route('master-data.head-offices.index')
            ->with('success', 'Head office berhasil diperbarui.');
    }

    public function destroy(string $head_office): RedirectResponse
    {
        $this->headOfficeService->delete($head_office);

        return redirect()
            ->route('master-data.head-offices.index')
            ->with('success', 'Head office berhasil dihapus.');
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
