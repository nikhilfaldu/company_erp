<?php

use Enquiry\Http\Controllers\EnquiryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::controller(EnquiryController::class)->group(function () {
        Route::resource('enquiry', EnquiryController::class);

        Route::patch('status-update/{id}', 'updateStatus')->name('enquiry.status.update');
        Route::patch('followups-status-update/{id}', 'updateStatusFollowup')->name('followup.status.update');

        Route::get('enquiry-followups/{id}', 'showFollowup')->name('enquiry.followups.show');
        Route::post('enquiry-followups/{id}', 'createFollowup')->name('enquiry.followups.create');
        Route::delete('delete-followups/{id}', 'destroyFollowup')->name('enquiry.followups.destroy');

        Route::get('/statusCounts', [EnquiryController::class, 'statusCounts'])->name('enquiry.statusCounts');

        Route::post('export-enquiry', 'exportEnquiry')->name('enquiry.export');
    });
});
