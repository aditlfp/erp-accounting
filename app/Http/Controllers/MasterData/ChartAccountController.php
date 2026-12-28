<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\ChartAccountRequest;
use App\Services\ChartAccountService;
use App\Services\TypeAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChartAccountController extends Controller
{
    public function __construct(
        private readonly ChartAccountService $chartAccountService,
        private readonly TypeAccountService $typeAccountService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->chartAccountService->getAllPaginated($this->filters($request)),
            'title' => 'Chart of Account',
            'description' => 'Kelola daftar akun keuangan lengkap untuk pelaporan dan transaksi akuntansi.',
            'moduleName' => 'Chart Account',
            'moduleNamePlural' => 'Chart Accounts',
            'routePrefix' => 'master-data.chart-accounts',
            'tableHeaders' => ['KD Account', 'Nama Account', 'Type', 'Currency', 'Saldo', 'Level', 'Status', 'Actions'],
            'rowPartial' => 'master-data.chart-accounts.partials.row',
            'filterPartial' => 'master-data.chart-accounts.partials.filters',
            'searchPlaceholder' => 'Cari kd_account atau nama account',
            'emptyStateTitle' => 'Belum ada chart account',
            'emptyStateDescription' => 'Tambahkan akun pertama untuk membangun struktur COA perusahaan.',
            'typeAccountOptions' => $this->selectOptions($this->typeAccountService->getForSelect()),
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Chart Account',
            'description' => 'Tambahkan akun baru ke dalam struktur chart of accounts.',
            'moduleName' => 'Chart Account',
            'routePrefix' => 'master-data.chart-accounts',
            'fieldsPartial' => 'master-data.chart-accounts.partials.fields',
            'formAction' => route('master-data.chart-accounts.store'),
            'formMethod' => 'POST',
            'item' => null,
            'typeAccountOptions' => $this->selectOptions($this->typeAccountService->getForSelect()),
        ]);
    }

    public function store(ChartAccountRequest $request): RedirectResponse
    {
        $this->chartAccountService->create($request->validated());

        return redirect()
            ->route('master-data.chart-accounts.index')
            ->with('success', 'Chart account berhasil ditambahkan.');
    }

    public function edit(string $chart_account): View
    {
        $item = $this->chartAccountService->findByUuid($chart_account);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Chart Account',
            'description' => 'Perbarui informasi akun tanpa mengubah kode akun yang sudah dibuat.',
            'moduleName' => 'Chart Account',
            'routePrefix' => 'master-data.chart-accounts',
            'fieldsPartial' => 'master-data.chart-accounts.partials.fields',
            'formAction' => route('master-data.chart-accounts.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
            'typeAccountOptions' => $this->selectOptions($this->typeAccountService->getForSelect()),
        ]);
    }

    public function update(ChartAccountRequest $request, string $chart_account): RedirectResponse
    {
        $this->chartAccountService->update($chart_account, $request->validated());

        return redirect()
            ->route('master-data.chart-accounts.index')
            ->with('success', 'Chart account berhasil diperbarui.');
    }

    public function destroy(string $chart_account): RedirectResponse
    {
        $this->chartAccountService->delete($chart_account);

        return redirect()
            ->route('master-data.chart-accounts.index')
            ->with('success', 'Chart account berhasil dihapus.');
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'type_account_id' => (string) $request->string('type_account_id'),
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
