<?php

use App\Http\Controllers\MasterData\BranchController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\MasterData\ChartAccountController;
use App\Http\Controllers\MasterData\CustomerController;
use App\Http\Controllers\AccountingReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MasterData\HeadOfficeController;
use App\Http\Controllers\MasterData\RegionController;
use App\Http\Controllers\MasterData\SupplierController;
use App\Http\Controllers\MasterData\TypeAccountController;
use App\Http\Controllers\MasterData\UserController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PayablePaymentController;
use App\Http\Controllers\PayableReportController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\ReceivablePaymentController;
use App\Http\Controllers\ReceivableReportController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'active.session', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'active.session'])->group(function () {
    Route::get('/workspace-search', \App\Http\Controllers\WorkspaceSearchController::class)
        ->middleware('throttle:90,1')->name('workspace.search');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('master-data')->name('master-data.')->group(function () {
        Route::resource('type-accounts', TypeAccountController::class)
            ->except(['show'])
            ->parameters(['type-accounts' => 'type_account']);

        Route::resource('chart-accounts', ChartAccountController::class)
            ->except(['show'])
            ->parameters(['chart-accounts' => 'chart_account']);

        Route::resource('customers', CustomerController::class)
            ->except(['show'])
            ->parameters(['customers' => 'customer']);

        Route::resource('suppliers', SupplierController::class)
            ->except(['show'])
            ->parameters(['suppliers' => 'supplier']);

        Route::resource('head-offices', HeadOfficeController::class)
            ->except(['show'])
            ->parameters(['head-offices' => 'head_office']);

        Route::resource('regions', RegionController::class)
            ->except(['show'])
            ->parameters(['regions' => 'region']);

        Route::resource('branches', BranchController::class)
            ->except(['show'])
            ->parameters(['branches' => 'branch']);

        Route::resource('users', UserController::class)
            ->except(['show'])
            ->parameters(['users' => 'user']);
    });

    Route::prefix('journals')->name('journals.')->group(function () {
        Route::get('/', [JournalController::class, 'index'])->name('index');
        Route::get('/create', [JournalController::class, 'create'])->name('create');
        Route::post('/', [JournalController::class, 'store'])->name('store');
        Route::get('/{journal}/edit', [JournalController::class, 'edit'])->name('edit');
        Route::get('/{journal}/print', [JournalController::class, 'print'])->name('print');
        Route::get('/{journal}', [JournalController::class, 'show'])->name('show');
        Route::put('/{journal}', [JournalController::class, 'update'])->name('update');
    });

    Route::prefix('sales-invoices')->name('sales-invoices.')->group(function () {
        Route::get('/', [SalesInvoiceController::class, 'index'])->name('index');
        Route::get('/create', [SalesInvoiceController::class, 'create'])->name('create');
        Route::post('/', [SalesInvoiceController::class, 'store'])->name('store');
        Route::get('/{salesInvoice}/edit', [SalesInvoiceController::class, 'edit'])->name('edit');
        Route::get('/{salesInvoice}/print', [SalesInvoiceController::class, 'print'])->name('print');
        Route::get('/{salesInvoice}/export-pdf', [SalesInvoiceController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{salesInvoice}', [SalesInvoiceController::class, 'show'])->name('show');
        Route::put('/{salesInvoice}', [SalesInvoiceController::class, 'update'])->name('update');
    });

    Route::prefix('receivable-payments')->name('receivable-payments.')->group(function () {
        Route::get('/', [ReceivablePaymentController::class, 'index'])->name('index');
        Route::get('/create', [ReceivablePaymentController::class, 'create'])->name('create');
        Route::post('/', [ReceivablePaymentController::class, 'store'])->name('store');
    });

    Route::prefix('reports/receivables')->name('reports.receivables.')->group(function () {
        Route::get('/customer', [ReceivableReportController::class, 'customer'])->name('customer');
        Route::get('/aging', [ReceivableReportController::class, 'aging'])->name('aging');
    });

    Route::prefix('purchase-invoices')->name('purchase-invoices.')->group(function () {
        Route::get('/', [PurchaseInvoiceController::class, 'index'])->name('index');
        Route::get('/create', [PurchaseInvoiceController::class, 'create'])->name('create');
        Route::post('/', [PurchaseInvoiceController::class, 'store'])->name('store');
        Route::get('/{purchaseInvoice}/edit', [PurchaseInvoiceController::class, 'edit'])->name('edit');
        Route::get('/{purchaseInvoice}', [PurchaseInvoiceController::class, 'show'])->name('show');
        Route::put('/{purchaseInvoice}', [PurchaseInvoiceController::class, 'update'])->name('update');
    });

    Route::prefix('payable-payments')->name('payable-payments.')->group(function () {
        Route::get('/', [PayablePaymentController::class, 'index'])->name('index');
        Route::get('/create', [PayablePaymentController::class, 'create'])->name('create');
        Route::post('/', [PayablePaymentController::class, 'store'])->name('store');
    });

    Route::prefix('reports/payables')->name('reports.payables.')->group(function () {
        Route::get('/supplier', [PayableReportController::class, 'supplier'])->name('supplier');
        Route::get('/aging', [PayableReportController::class, 'aging'])->name('aging');
    });

    Route::prefix('reports/accounting')->name('reports.accounting.')->group(function () {
        Route::get('/opening-balance', [AccountingReportController::class, 'openingBalance'])->name('opening-balance');
        Route::get('/ending-balance', [AccountingReportController::class, 'endingBalance'])->name('ending-balance');
        Route::get('/general-ledger', [AccountingReportController::class, 'generalLedger'])->name('general-ledger');
        Route::get('/cash-flow', [AccountingReportController::class, 'cashFlow'])->name('cash-flow');
        Route::get('/profit-and-loss', [AccountingReportController::class, 'profitAndLoss'])->name('profit-and-loss');
        Route::get('/balance-sheet', [AccountingReportController::class, 'balanceSheet'])->name('balance-sheet');
        Route::get('/consolidated-balance-sheet', [AccountingReportController::class, 'consolidatedBalanceSheet'])->name('consolidated-balance-sheet');
        Route::get('/consolidated-profit-and-loss', [AccountingReportController::class, 'consolidatedProfitAndLoss'])->name('consolidated-profit-and-loss');
        Route::get('/{report}/print', [AccountingReportController::class, 'print'])
            ->whereIn('report', \App\Services\ReportService::REPORT_KEYS)
            ->name('print');
        Route::get('/{report}/export-pdf', [AccountingReportController::class, 'exportPdf'])
            ->whereIn('report', \App\Services\ReportService::REPORT_KEYS)
            ->name('export-pdf');
    });
});

require __DIR__.'/auth.php';
