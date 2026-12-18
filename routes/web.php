<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'handleWebLogin'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [ReportController::class, 'dashboard'])->name('home');
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');

    // Transaksi (F-02, F-03, F-05)
    Route::get('/transactions', [TransactionController::class, 'indexHistory'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])
        ->whereNumber('id')
        ->name('transactions.show');
    Route::post('/transactions', [TransactionController::class, 'storeWebTransaction'])
        ->middleware('role:record_transaction')
        ->name('transactions.store');
    Route::post('/transactions/cancel-last', [TransactionController::class, 'cancelLast'])
        ->middleware('role:cancel_transaction')
        ->name('transactions.cancel-last');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('role:delete_transaction')
        ->name('transactions.destroy');

    // Laporan & Ekspor (F-07, F-08, F-10)
    Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
    Route::get('/reports/balance-sheet', [ReportController::class, 'balanceSheet'])->name('reports.balance-sheet');
    Route::get('/reports/preview-pdf', [ReportController::class, 'previewPdf'])->name('reports.preview-pdf');
    Route::get('/reports/export/{format}', [ReportController::class, 'export'])
        ->middleware('role:export_report')
        ->name('reports.export');

    // Kelola Kategori (DPPL UC-02)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->middleware('role:manage_category')
        ->name('categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->whereNumber('id')
        ->middleware('role:manage_category')
        ->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('role:manage_category')
        ->name('categories.destroy');

    // Asisten Kasku (Web Chat & Simulasi)
    Route::get('/assistant', [TransactionController::class, 'assistantPage'])->name('assistant.index');
    Route::post('/assistant/preview', [TransactionController::class, 'previewFromChat'])
        ->middleware('role:record_transaction')
        ->name('assistant.preview');
    Route::post('/assistant/message', [TransactionController::class, 'handleWebChatMessage'])
        ->name('assistant.message');

    // Pengaturan & Bantuan (F-06)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])
        ->middleware('role:manage_settings')
        ->name('settings.profile');
    Route::post('/settings/telegram', [SettingsController::class, 'updateTelegramLink'])
        ->name('settings.telegram');
    Route::post('/settings/reset-demo', [SettingsController::class, 'resetDemoData'])
        ->middleware('role:manage_settings')
        ->name('settings.reset-demo');
    Route::get('/help', [SettingsController::class, 'help'])->name('help.index');
});
