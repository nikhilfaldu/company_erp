<?php

use Illuminate\Support\Facades\Route;
use StaffLeaveBalance\Http\Controllers\LeaveBalanceController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('leavebalance', LeaveBalanceController::class);
    Route::post('export-leavebalance', [LeaveBalanceController::class, 'exportLeaveBalance'])->name('export-leavebalance');
});
