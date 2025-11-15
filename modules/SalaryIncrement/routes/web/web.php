<?php

use Department\Http\Controllers\DepartmentController;
use Illuminate\Support\Facades\Route;
use SalaryIncrement\Http\Controllers\SalaryIncrementController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('salary-increments', SalaryIncrementController::class);
    Route::post('export-salaryincdata', [SalaryIncrementController::class, 'exportSalaryIncrementdata'])->name('export-salaryincdata');
});
