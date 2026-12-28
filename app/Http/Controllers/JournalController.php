<?php

namespace App\Http\Controllers;

use App\Http\Requests\Journal\JournalRequest;
use App\Services\BranchService;
use App\Services\ChartAccountService;
use App\Services\JournalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function __construct(
        private readonly BranchService $branchService,
        private readonly ChartAccountService $chartAccountService,
        private readonly JournalService $journalService,
    ) {}

    public function index(Request $request): View
    {
        return view('journals.index', [
            'records' => $this->journalService->getAllPaginated($this->filters($request)),
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'transactionTypeOptions' => $this->transactionTypeOptions(),
        ]);
    }

    public function create(Request $request): View
    {
        $generatedNumber = $this->journalService->generateTransactionNumber(
            $request->string('tanggal')->toString() ?: now()->toDateString(),
        );

        return view('journals.create', $this->formViewData([
            'title' => 'Create General Journal',
            'description' => 'Catat jurnal umum dengan pasangan debit dan kredit yang seimbang.',
            'formAction' => route('journals.store'),
            'formMethod' => 'POST',
            'journal' => null,
            'generatedNumber' => $generatedNumber,
        ]));
    }

    public function store(JournalRequest $request): RedirectResponse
    {
        $journal = $this->journalService->create([
            ...$request->validated(),
            'created_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('journals.show', $journal->uuid)
            ->with('success', 'Jurnal umum berhasil disimpan.');
    }

    public function show(string $journal): View
    {
        $record = $this->journalService->findByUuid($journal);
        abort_if(! $record, 404);

        return view('journals.show', [
            'journal' => $record,
            'totals' => $this->detailTotals($record),
        ]);
    }

    public function edit(string $journal): View
    {
        $record = $this->journalService->findByUuid($journal);
        abort_if(! $record, 404);

        return view('journals.edit', $this->formViewData([
            'title' => 'Edit General Journal',
            'description' => 'Perbarui detail jurnal dan pastikan total debit serta kredit tetap seimbang.',
            'formAction' => route('journals.update', $record->uuid),
            'formMethod' => 'PUT',
            'journal' => $record,
            'generatedNumber' => $record->no_trans,
        ]));
    }

    public function update(JournalRequest $request, string $journal): RedirectResponse
    {
        $record = $this->journalService->update($journal, [
            ...$request->validated(),
            'created_by' => $request->user()->uuid,
        ]);

        return redirect()
            ->route('journals.show', $record->uuid)
            ->with('success', 'Jurnal umum berhasil diperbarui.');
    }

    public function print(string $journal): View
    {
        $record = $this->journalService->findByUuid($journal);
        abort_if(! $record, 404);

        return view('journals.print', [
            'journal' => $record,
            'totals' => $this->detailTotals($record),
        ]);
    }

    private function formViewData(array $data): array
    {
        return [
            ...$data,
            'branchOptions' => $this->selectOptions($this->branchService->getForSelect()),
            'transactionTypeOptions' => $this->transactionTypeOptions(),
            'chartAccountOptions' => $this->selectOptions($this->chartAccountService->getForSelect()),
            'journalRows' => $this->journalRows($data['journal'] ?? null),
        ];
    }

    private function filters(Request $request): array
    {
        return array_filter([
            'search' => (string) $request->string('search'),
            'cabang_id' => (string) $request->string('cabang_id'),
            'jenis_transaksi' => (string) $request->string('jenis_transaksi'),
            'tanggal_from' => (string) $request->string('tanggal_from'),
            'tanggal_to' => (string) $request->string('tanggal_to'),
        ], fn ($value) => $value !== '');
    }

    private function transactionTypeOptions(): array
    {
        return [
            'manual' => 'Manual',
            'opening_balance' => 'Opening Balance',
            'adjustment' => 'Adjustment',
            'closing' => 'Closing',
            'sales' => 'Sales',
            'purchase' => 'Purchase',
        ];
    }

    private function selectOptions($options): array
    {
        return collect($options)->pluck('label', 'value')->all();
    }

    private function journalRows($journal): array
    {
        $debitRows = collect(old('debit_rows', $journal?->details?->where('posisi', 'debit')->map(fn ($detail) => [
            'chart_account_id' => $detail->chart_account_id,
            'nominal' => (float) $detail->nominal,
        ])->values()->all() ?? [['chart_account_id' => '', 'nominal' => '']]))->values()->all();

        $creditRows = collect(old('credit_rows', $journal?->details?->where('posisi', 'kredit')->map(fn ($detail) => [
            'chart_account_id' => $detail->chart_account_id,
            'nominal' => (float) $detail->nominal,
        ])->values()->all() ?? [['chart_account_id' => '', 'nominal' => '']]))->values()->all();

        return [
            'debit' => count($debitRows) > 0 ? $debitRows : [['chart_account_id' => '', 'nominal' => '']],
            'credit' => count($creditRows) > 0 ? $creditRows : [['chart_account_id' => '', 'nominal' => '']],
        ];
    }

    private function detailTotals($journal): array
    {
        return $this->journalService->calculateJournalTotals(
            $journal->details->where('posisi', 'debit')->map(fn ($detail) => ['nominal' => (float) $detail->nominal])->all(),
            $journal->details->where('posisi', 'kredit')->map(fn ($detail) => ['nominal' => (float) $detail->nominal])->all(),
        );
    }
}
