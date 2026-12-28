<?php

namespace App\Services;

use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Models\ChartAccount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ChartAccountService
{
    public function __construct(
        private readonly ChartAccountRepositoryInterface $chartAccountRepository,
    ) {}

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->chartAccountRepository->getAllPaginated($filters, $perPage);
    }

    public function findByUuid(string $uuid): ?ChartAccount
    {
        return $this->chartAccountRepository->findByUuid($uuid);
    }

    public function getForSelect(?string $search = null): Collection
    {
        return $this->chartAccountRepository->getForSelect($search);
    }

    public function findActive(array $filters = []): Collection
    {
        return $this->chartAccountRepository->findActive($filters);
    }

    public function create(array $attributes): ChartAccount
    {
        $this->ensureKdAccountIsUnique($attributes['kd_account']);

        return $this->chartAccountRepository->create($attributes);
    }

    public function update(string $uuid, array $attributes): ChartAccount
    {
        $chartAccount = $this->findOrFail($uuid);

        if (
            array_key_exists('kd_account', $attributes)
            && $attributes['kd_account'] !== $chartAccount->kd_account
        ) {
            throw ValidationException::withMessages([
                'kd_account' => 'kd_account tidak dapat diubah setelah account dibuat.',
            ]);
        }

        return $this->chartAccountRepository->update($chartAccount, $attributes);
    }

    public function delete(string $uuid): bool
    {
        $chartAccount = $this->findOrFail($uuid);

        if ($this->chartAccountRepository->isUsedInJournalEntries($chartAccount->uuid)) {
            throw ValidationException::withMessages([
                'chart_account' => 'Akun tidak dapat dihapus karena sudah digunakan di jurnal.',
            ]);
        }

        return $this->chartAccountRepository->delete($chartAccount);
    }

    private function ensureKdAccountIsUnique(string $kdAccount, ?string $exceptUuid = null): void
    {
        if (! $this->chartAccountRepository->kdAccountExists($kdAccount, $exceptUuid)) {
            return;
        }

        throw ValidationException::withMessages([
            'kd_account' => 'kd_account harus unik.',
        ]);
    }

    private function findOrFail(string $uuid): ChartAccount
    {
        return $this->findByUuid($uuid)
            ?? throw new \InvalidArgumentException('Chart account not found.');
    }
}
