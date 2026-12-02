<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseReportController;
use App\Http\Controllers\IncomeReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CashFlowReportController;

Route::redirect('/', '/login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('accounts', AccountController::class);

    Route::view('/reports', 'reports.index')->name('reports.index');

    // Expense Report
    Route::get('/reports/expenses', [ExpenseReportController::class, 'index'])->name('reports.expenses');
    Route::get('/reports/expenses/export/excel', [ExpenseReportController::class, 'exportExcel'])->name('reports.expenses.excel');
    Route::get('/reports/expenses/export/pdf', [ExpenseReportController::class, 'exportPdf'])->name('reports.expenses.pdf');

    // Income Report
    Route::get('/reports/income', [IncomeReportController::class, 'index'])->name('reports.income');
    Route::get('/reports/income/export/excel', [IncomeReportController::class, 'exportExcel'])->name('reports.income.excel');
    Route::get('/reports/income/export/pdf', [IncomeReportController::class, 'exportPdf'])->name('reports.income.pdf');

    // Cash Flow Report
    Route::get('/reports/cash-flow', [CashFlowReportController::class, 'index'])->name('reports.cash-flow');
    Route::get('/reports/cash-flow/export/excel', [CashFlowReportController::class, 'exportExcel'])->name('reports.cash-flow.excel');
    Route::get('/reports/cash-flow/export/pdf', [CashFlowReportController::class, 'exportPdf'])->name('reports.cash-flow.pdf');
});

Route::prefix('transactions')->name('transactions.')->group(function () {
    Route::get('/', [TransactionController::class, 'index'])->name('index');

    Route::get('/income', [TransactionController::class, 'createIncome'])->name('create.income');
    Route::post('/income', [TransactionController::class, 'storeIncome'])->name('store.income');

    Route::get('/expense', [TransactionController::class, 'createExpense'])->name('create.expense');
    Route::post('/expense', [TransactionController::class, 'storeExpense'])->name('store.expense');

    Route::get('/transfer', [TransactionController::class, 'createTransfer'])->name('create.transfer');
    Route::post('/transfer', [TransactionController::class, 'storeTransfer'])->name('store.transfer');
});

Route::get('/history', [HistoryController::class, 'index'])->name('history.index');

require __DIR__.'/auth.php';
