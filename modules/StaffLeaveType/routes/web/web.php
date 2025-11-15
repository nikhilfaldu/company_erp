<?php

use Illuminate\Support\Facades\Route;
use StaffLeaveType\Http\Controllers\LeaveTypeController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('leavetype', LeaveTypeController::class);
    Route::post('export-leavetype', [LeaveTypeController::class, 'exportLeaveType'])->name('export-leavetype');

});
