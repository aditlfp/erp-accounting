<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\TypeAccountRequest;
use App\Services\TypeAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TypeAccountController extends Controller
{
    public function __construct(
        private readonly TypeAccountService $typeAccountService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->typeAccountService->getAllPaginated($this->filters($request)),
            'title' => 'Type Account',
            'description' => 'Kelola kelompok akun utama untuk menyusun struktur chart of accounts.',
            'moduleName' => 'Type Account',
            'moduleNamePlural' => 'Type Accounts',
            'routePrefix' => 'master-data.type-accounts',
            'tableHeaders' => ['Code', 'Name', 'Description', 'Status', 'Actions'],
            'rowPartial' => 'master-data.type-accounts.partials.row',
            'searchPlaceholder' => 'Cari code atau nama type account',
            'emptyStateTitle' => 'Belum ada type account',
            'emptyStateDescription' => 'Tambahkan type account pertama untuk mulai menyusun kategori akun.',
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Type Account',
            'description' => 'Buat kategori akun baru untuk kebutuhan chart of accounts.',
            'moduleName' => 'Type Account',
            'routePrefix' => 'master-data.type-accounts',
            'fieldsPartial' => 'master-data.type-accounts.partials.fields',
            'formAction' => route('master-data.type-accounts.store'),
            'formMethod' => 'POST',
            'item' => null,
        ]);
    }

    public function store(TypeAccountRequest $request): RedirectResponse
    {
        $this->typeAccountService->create($request->validated());

        return redirect()
            ->route('master-data.type-accounts.index')
            ->with('success', 'Type account berhasil ditambahkan.');
    }

    public function edit(string $type_account): View
    {
        $item = $this->typeAccountService->findByUuid($type_account);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Type Account',
            'description' => 'Perbarui informasi type account tanpa mengubah struktur modul lain.',
            'moduleName' => 'Type Account',
            'routePrefix' => 'master-data.type-accounts',
            'fieldsPartial' => 'master-data.type-accounts.partials.fields',
            'formAction' => route('master-data.type-accounts.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
        ]);
    }

    public function update(TypeAccountRequest $request, string $type_account): RedirectResponse
    {
        $this->typeAccountService->update($type_account, $request->validated());

        return redirect()
            ->route('master-data.type-accounts.index')
            ->with('success', 'Type account berhasil diperbarui.');
    }

    public function destroy(string $type_account): RedirectResponse
    {
        $this->typeAccountService->delete($type_account);

        return redirect()
            ->route('master-data.type-accounts.index')
            ->with('success', 'Type account berhasil dihapus.');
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
