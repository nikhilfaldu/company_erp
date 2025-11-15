<?php

use Illuminate\Support\Facades\Route;
use RanndassEnquiry\Http\Controllers\RanndassEnquiryController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('ranndass-enquiry', RanndassEnquiryController::class);

    Route::post('export-ranndass-enquiry', [RanndassEnquiryController::class, 'exportRanndassEnquiry'])->name('export-ranndass-enquiry');

    Route::post('ranndass-enquiry/{id}/send-email', [RanndassEnquiryController::class, 'sendEmail'])->name('ranndass-enquiry.send-email');
});