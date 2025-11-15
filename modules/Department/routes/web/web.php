<?php

use Department\Http\Controllers\DepartmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('/department', DepartmentController::class);
    Route::post('/department/export', [DepartmentController::class, 'exportDepartment'])->name('department.export');
});