<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use App\Services\BranchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
        private readonly BranchService $branchService,
    ) {}

    public function index(Request $request): View
    {
        return view('activity-logs.index', [
            'records' => $this->activityLogService->getAllPaginated($this->filters($request)),
            'branchOptions' => $this->branchService->getForSelect()->pluck('label', 'value')->all(),
            'actionOptions' => $this->activityLogService->actionOptions(),
        ]);
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'date_from' => (string) $request->string('date_from'),
            'date_to' => (string) $request->string('date_to'),
            'branch_id' => (string) $request->string('branch_id'),
            'action' => (string) $request->string('action'),
        ], fn ($value) => $value !== '');
    }
}
