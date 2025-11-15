<?php

use ExpenseSupplier\Http\Controllers\ExpenseSupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('expenseSupplier', ExpenseSupplierController::class);
    Route::post('export-expenseSupplier', [ExpenseSupplierController::class, 'exportExpenseSuppliers'])->name('export-expenseSupplier');
});
