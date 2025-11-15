<?php

use Career\Http\Controllers\CareerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::controller(CareerController::class)->group(function () {
        Route::resource('career', CareerController::class);

        Route::get('/career-status-history/{id}', [CareerController::class, 'careerStatues'])->name('career.statusHistory');

        Route::get('/career-details/{id}', [CareerController::class, 'careerDetails'])->name('career.careerDetails');

        Route::delete('career/deleteExperienceDetail/{id}', [CareerController::class, 'deleteExperienceDetail'])->name('career.deleteExperienceDetail');

        // Status Updates
        Route::patch('career-status-update/{id}', [CareerController::class, 'updateStatus'])->name('career.status.update');
        Route::patch('followups-status-update/{id}', 'updateStatusFollowup')->name('followup.status.update');

        // Follow-ups
        Route::get('career-followups/{id}', 'showFollowup')->name('career.followups.show');
        Route::post('career-followups/{id}', 'createFollowup')->name('career.followups.create');
        Route::delete('career-delete-followups/{id}', 'destroyFollowup')->name('career.followups.destroy');
        Route::get('career-followups/edit/{id}', 'editFollowup')->name('career.followups.edit');
        Route::patch('career-followups/update/{id}', 'updateFollowup')->name('career.followups.update');
        Route::patch('career-followups/status/{id}', 'updateStatusFollowup')->name('career.followups.status.update');

        // Payments & Fees
        Route::post('store-career-fees', 'storeFees')->name('career.fees.store');
        Route::get('career-payments', 'careerPayments')->name('career.payments');
        Route::get('career-payments/receipt/{career_id}', 'paymentReceipt')->name('career.payments.receipt');
        Route::post('career-fee-setup', 'addCareerSetupFees')->name('career.fee.setup.store');
        Route::get('career-fee-setup', 'viewCareerSetupFees')->name('career.fee.setup.view');

        // Export Routes
        Route::post('export-career', 'exportCareer')->name('career.export');

        // New route for fetching job titles
        Route::get('job-titles', 'getJobTitles')->name('career.job_titles');

        // Route for fetching status counts
        Route::get('/status-counts', [CareerController::class, 'getStatusCounts'])->name('career.statusCounts');
    });
});