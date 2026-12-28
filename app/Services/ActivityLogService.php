<?php

namespace App\Services;

use App\Interfaces\Repositories\ActivityLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ActivityLogService
{
    public function __construct(
        private readonly ActivityLogRepositoryInterface $activityLogRepository,
    ) {}

    public function log(string $event, array $context = []): void
    {
        [$module, $action] = $this->resolveModuleAction($event, $context);

        $this->activityLogRepository->create([
            'user_id' => $context['user_id'] ?? auth()->user()?->uuid,
            'module' => $module,
            'action' => $action,
            'description' => $context['description'] ?? null,
            'reference_type' => $context['reference_type'] ?? null,
            'reference_id' => $context['reference_id'] ?? null,
            'branch_id' => $context['branch_id'] ?? ($context['cabang_id'] ?? null),
            'ip_address' => $context['ip_address'] ?? request()?->ip(),
            'created_at' => $context['created_at'] ?? now(),
        ]);
    }

    public function getAllPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->activityLogRepository->getAllPaginated($filters, $perPage);
    }

    public function actionOptions(): array
    {
        return [
            'create' => 'Create',
            'update' => 'Update',
            'delete' => 'Delete',
            'payment' => 'Payment',
            'closing' => 'Closing',
            'login' => 'Login',
            'important_accounting_action' => 'Important Accounting Action',
        ];
    }

    public function logModelEvent(string $event, Model $model, array $context = []): void
    {
        $this->log($event, [
            'description' => $context['description'] ?? class_basename($model).' '.($model->uuid ?? $model->getKey()),
            'reference_type' => class_basename($model),
            'reference_id' => $model->uuid ?? (string) $model->getKey(),
            ...$context,
        ]);
    }

    public function trackCreate(string $module, string $description, array $context = []): void
    {
        $this->log($module.'.create', [
            'description' => $description,
            ...$context,
        ]);
    }

    public function trackUpdate(string $module, string $description, array $context = []): void
    {
        $this->log($module.'.update', [
            'description' => $description,
            ...$context,
        ]);
    }

    public function trackDelete(string $module, string $description, array $context = []): void
    {
        $this->log($module.'.delete', [
            'description' => $description,
            ...$context,
        ]);
    }

    public function trackPayment(string $module, string $description, array $context = []): void
    {
        $this->log($module.'.payment', [
            'description' => $description,
            ...$context,
        ]);
    }

    public function trackClosing(string $module, string $description, array $context = []): void
    {
        $this->log($module.'.closing', [
            'description' => $description,
            ...$context,
        ]);
    }

    public function trackLogin(string $description = 'User login', array $context = []): void
    {
        $this->log('auth.login', [
            'description' => $description,
            ...$context,
        ]);
    }

    public function trackImportantAccountingAction(string $module, string $description, array $context = []): void
    {
        $this->log($module.'.important_accounting_action', [
            'description' => $description,
            ...$context,
        ]);
    }

    private function resolveModuleAction(string $event, array $context): array
    {
        if (isset($context['module'], $context['action'])) {
            return [(string) $context['module'], (string) $context['action']];
        }

        $parts = explode('.', $event, 2);
        $module = Str::snake((string) ($parts[0] ?? 'system'));
        $action = Str::snake((string) ($parts[1] ?? 'activity'));
        $action = match ($action) {
            'created' => 'create',
            'updated' => 'update',
            'deleted' => 'delete',
            default => $action,
        };

        return [$module, $action];
    }
}
