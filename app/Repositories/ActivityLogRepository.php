<?php

namespace App\Repositories;

use App\Interfaces\Repositories\ActivityLogRepositoryInterface;
use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogRepository implements ActivityLogRepositoryInterface
{
    public function getAllPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->query($filters)
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): ActivityLog
    {
        return ActivityLog::query()->create($attributes);
    }

    private function query(array $filters = []): Builder
    {
        return ActivityLog::query()
            ->with(['user', 'branch'])
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $innerQuery) use ($search): void {
                    $innerQuery->where('module', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('reference_type', 'like', "%{$search}%")
                        ->orWhere('reference_id', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        })
                        ->orWhereHas('branch', function (Builder $branchQuery) use ($search): void {
                            $branchQuery->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['module'] ?? null, function (Builder $query, string $module): void {
                $query->where('module', $module);
            })
            ->when($filters['action'] ?? null, function (Builder $query, string $action): void {
                $query->where('action', $action);
            })
            ->when($filters['user_id'] ?? null, function (Builder $query, string $userId): void {
                $query->where('user_id', $userId);
            })
            ->when($filters['branch_id'] ?? null, function (Builder $query, string $branchId): void {
                $query->where('branch_id', $branchId);
            })
            ->when($filters['date_from'] ?? null, function (Builder $query, string $dateFrom): void {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($filters['date_to'] ?? null, function (Builder $query, string $dateTo): void {
                $query->whereDate('created_at', '<=', $dateTo);
            });
    }
}
