<?php

use Illuminate\Support\Facades\Route;
use StaffLeaveApproval\Http\Controllers\LeaveApprovalController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::controller(LeaveApprovalController::class)->group(function () {
        Route::get('first-leaveapproval', 'first_leave_approval')->name('firstleaveapproval');
        Route::get('second-leaveapproval', 'second_leave_approval')->name('secondleaveapproval');
        Route::post('first-leaveapprove/{leave_id}', 'first_approve')->name('firstleaveapprove');
        Route::post('second-leaveapprove/{leave_id}', 'second_approve')->name('secondleaveapprove');
        Route::post('export-first-leave', 'exportFirstLeave')->name('export-first-leave');
        Route::post('export-second-leave', 'exportSecondLeave')->name('export-second-leave');
        Route::post('first-multipleleaveapprove', 'first_multipleapprove')->name('firstmultipleapprove');
        Route::post('second-multipleleaveapprove', 'second_multipleapprove')->name('secondmultipleapprove');
    });
});
