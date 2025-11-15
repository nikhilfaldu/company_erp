<?php

use Expense\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('expense', ExpenseController::class);
    Route::post('export-expense', [ExpenseController::class, 'exportExpenses'])->name('export-expense');
    Route::get('expense/{id}/download', [ExpenseController::class, 'download'])->name('expense.download');
    Route::get('expense/{id}/invoice', [ExpenseController::class, 'invoice'])->name('expense.invoice');
    Route::get('invoice-download/{id}/{type}', [ExpenseController::class, 'downloadRemoveInvoice'])->name('invoice.downloadRemove');
    Route::post('invoice-upload/{id}', [ExpenseController::class, 'uploadInvoice'])->name('invoice.uploadInvoice');
});
