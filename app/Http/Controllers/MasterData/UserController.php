<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\UserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->userService->getAllPaginated($this->filters($request)),
            'title' => 'User',
            'description' => 'Kelola akun pengguna internal yang akan mengakses sistem ERP.',
            'moduleName' => 'User',
            'moduleNamePlural' => 'Users',
            'routePrefix' => 'master-data.users',
            'tableHeaders' => ['Name', 'Username', 'Email', 'Status', 'Actions'],
            'rowPartial' => 'master-data.users.partials.row',
            'searchPlaceholder' => 'Cari nama, username, atau email user',
            'emptyStateTitle' => 'Belum ada user',
            'emptyStateDescription' => 'Tambahkan user pertama untuk mulai mengatur akses internal.',
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah User',
            'description' => 'Buat akun pengguna baru untuk akses ke aplikasi ERP.',
            'moduleName' => 'User',
            'routePrefix' => 'master-data.users',
            'fieldsPartial' => 'master-data.users.partials.fields',
            'formAction' => route('master-data.users.store'),
            'formMethod' => 'POST',
            'item' => null,
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->userService->create($request->validated());

        return redirect()
            ->route('master-data.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(string $user): View
    {
        $item = $this->userService->findByUuid($user);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit User',
            'description' => 'Perbarui akun pengguna tanpa mengganggu struktur otorisasi yang ada.',
            'moduleName' => 'User',
            'routePrefix' => 'master-data.users',
            'fieldsPartial' => 'master-data.users.partials.fields',
            'formAction' => route('master-data.users.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
        ]);
    }

    public function update(UserRequest $request, string $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated());

        return redirect()
            ->route('master-data.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(string $user): RedirectResponse
    {
        $this->userService->delete($user);

        return redirect()
            ->route('master-data.users.index')
            ->with('success', 'User berhasil dihapus.');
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
