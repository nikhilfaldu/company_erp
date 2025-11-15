<?php

use ExpenseType\Http\Controllers\ExpenseTypeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('expenseType', ExpenseTypeController::class);
    Route::post('export-expenseType', [ExpenseTypeController::class, 'exportExpenseTypes'])->name('export-expenseType');
});
