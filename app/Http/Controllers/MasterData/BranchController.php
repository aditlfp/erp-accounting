<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\BranchRequest;
use App\Services\BranchService;
use App\Services\HeadOfficeService;
use App\Services\RegionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly HeadOfficeService $headOfficeService,
        private readonly RegionService $regionService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->branchService->getAllPaginated($this->filters($request)),
            'title' => 'Branch',
            'description' => 'Kelola data cabang berdasarkan head office dan region operasional.',
            'moduleName' => 'Branch',
            'moduleNamePlural' => 'Branches',
            'routePrefix' => 'master-data.branches',
            'tableHeaders' => ['Code', 'Name', 'Head Office', 'Region', 'Phone', 'Status', 'Actions'],
            'rowPartial' => 'master-data.branches.partials.row',
            'filterPartial' => 'master-data.branches.partials.filters',
            'searchPlaceholder' => 'Cari code, nama, email, atau telepon branch',
            'emptyStateTitle' => 'Belum ada branch',
            'emptyStateDescription' => 'Tambahkan branch pertama untuk mulai menyusun jaringan operasional.',
            'headOfficeOptions' => $this->selectOptions($this->headOfficeService->getForSelect()),
            'regionOptions' => $this->selectOptions($this->regionService->getForSelect()),
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Branch',
            'description' => 'Lengkapi data cabang baru beserta relasi head office dan region.',
            'moduleName' => 'Branch',
            'routePrefix' => 'master-data.branches',
            'fieldsPartial' => 'master-data.branches.partials.fields',
            'formAction' => route('master-data.branches.store'),
            'formMethod' => 'POST',
            'item' => null,
            'headOfficeOptions' => $this->selectOptions($this->headOfficeService->getForSelect()),
            'regionOptions' => $this->selectOptions($this->regionService->getForSelect()),
        ]);
    }

    public function store(BranchRequest $request): RedirectResponse
    {
        $this->branchService->create($request->validated());

        return redirect()
            ->route('master-data.branches.index')
            ->with('success', 'Branch berhasil ditambahkan.');
    }

    public function edit(string $branch): View
    {
        $item = $this->branchService->findByUuid($branch);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Branch',
            'description' => 'Perbarui data cabang dan pastikan relasi organisasi tetap sesuai.',
            'moduleName' => 'Branch',
            'routePrefix' => 'master-data.branches',
            'fieldsPartial' => 'master-data.branches.partials.fields',
            'formAction' => route('master-data.branches.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
            'headOfficeOptions' => $this->selectOptions($this->headOfficeService->getForSelect()),
            'regionOptions' => $this->selectOptions($this->regionService->getForSelect()),
        ]);
    }

    public function update(BranchRequest $request, string $branch): RedirectResponse
    {
        $this->branchService->update($branch, $request->validated());

        return redirect()
            ->route('master-data.branches.index')
            ->with('success', 'Branch berhasil diperbarui.');
    }

    public function destroy(string $branch): RedirectResponse
    {
        $this->branchService->delete($branch);

        return redirect()
            ->route('master-data.branches.index')
            ->with('success', 'Branch berhasil dihapus.');
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'head_office_id' => (string) $request->string('head_office_id'),
            'region_id' => (string) $request->string('region_id'),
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

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }
}
