<?php

use Illuminate\Support\Facades\Route;
use StaffLeaveApply\Http\Controllers\LeaveApplyController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('leaveapply', LeaveApplyController::class);
});
