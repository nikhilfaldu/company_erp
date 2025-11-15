<?php

use Illuminate\Support\Facades\Route;
use Roles\Http\Controllers\RoleController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('role', RoleController::class);
    Route::post('export-role', [RoleController::class, 'exportRole'])->name('export-role');
});
