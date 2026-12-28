<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\SettingsUpdateRequest;
use App\Services\BranchService;
use App\Services\HeadOfficeService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsService $settingsService,
        private readonly HeadOfficeService $headOfficeService,
        private readonly BranchService $branchService,
    ) {}

    public function edit(): View
    {
        return view('settings.edit', [
            'settings' => $this->settingsService->all(),
            'headOfficeOptions' => $this->headOfficeService->getForSelect()->pluck('label', 'value')->all(),
            'branchOptions' => $this->branchService->getForSelect()->pluck('label', 'value')->all(),
        ]);
    }

    public function update(SettingsUpdateRequest $request): RedirectResponse
    {
        $this->settingsService->update($request->validated(), $request->file('logo'));

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
