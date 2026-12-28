<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\RegionRequest;
use App\Services\RegionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegionController extends Controller
{
    public function __construct(
        private readonly RegionService $regionService,
    ) {}

    public function index(Request $request): View
    {
        return view('master-data.index', [
            'records' => $this->regionService->getAllPaginated($this->filters($request)),
            'title' => 'Region',
            'description' => 'Kelola area region untuk mengelompokkan cabang dan wilayah operasional.',
            'moduleName' => 'Region',
            'moduleNamePlural' => 'Regions',
            'routePrefix' => 'master-data.regions',
            'tableHeaders' => ['Code', 'Name', 'Description', 'Status', 'Actions'],
            'rowPartial' => 'master-data.regions.partials.row',
            'searchPlaceholder' => 'Cari code atau nama region',
            'emptyStateTitle' => 'Belum ada region',
            'emptyStateDescription' => 'Tambahkan region pertama untuk membagi area operasional perusahaan.',
        ]);
    }

    public function create(): View
    {
        return view('master-data.form', [
            'title' => 'Tambah Region',
            'description' => 'Buat region baru untuk mendukung pengelompokan cabang.',
            'moduleName' => 'Region',
            'routePrefix' => 'master-data.regions',
            'fieldsPartial' => 'master-data.regions.partials.fields',
            'formAction' => route('master-data.regions.store'),
            'formMethod' => 'POST',
            'item' => null,
        ]);
    }

    public function store(RegionRequest $request): RedirectResponse
    {
        $this->regionService->create($request->validated());

        return redirect()
            ->route('master-data.regions.index')
            ->with('success', 'Region berhasil ditambahkan.');
    }

    public function edit(string $region): View
    {
        $item = $this->regionService->findByUuid($region);
        abort_if(! $item, 404);

        return view('master-data.form', [
            'title' => 'Edit Region',
            'description' => 'Perbarui data region agar tetap akurat untuk kebutuhan cabang.',
            'moduleName' => 'Region',
            'routePrefix' => 'master-data.regions',
            'fieldsPartial' => 'master-data.regions.partials.fields',
            'formAction' => route('master-data.regions.update', $item->uuid),
            'formMethod' => 'PUT',
            'item' => $item,
        ]);
    }

    public function update(RegionRequest $request, string $region): RedirectResponse
    {
        $this->regionService->update($region, $request->validated());

        return redirect()
            ->route('master-data.regions.index')
            ->with('success', 'Region berhasil diperbarui.');
    }

    public function destroy(string $region): RedirectResponse
    {
        $this->regionService->delete($region);

        return redirect()
            ->route('master-data.regions.index')
            ->with('success', 'Region berhasil dihapus.');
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
