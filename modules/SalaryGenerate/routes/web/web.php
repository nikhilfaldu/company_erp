<?php

use Illuminate\Support\Facades\Route;
use SalaryGenerate\Http\Controllers\SalaryDetailsController;
use SalaryGenerate\Http\Controllers\SalaryGenerateController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('salary-generate', SalaryGenerateController::class);
    Route::controller(SalaryGenerateController::class)->group(function () {
        Route::get('salary-generate/{id}/usersalarylist', 'usersalarylist')->name('usersalarylist');
        Route::get('salary-generate/{id}/{month}/salaryslip', 'salaryslip')->name('salaryslip');
        Route::get('salary-generate-download/{id}/{month}/salaryslip', 'downloadsalarypdf')->name('salaryslipdownload');
        Route::get('salary-report-download', 'export')->name('export-salary-report');
        Route::get('salary-overview/{id}', 'usersalaryoverview')->name('user-salary-overview');
        Route::get('salary-paidunpaid/{is}', 'paidUnpaid')->name('salary.paidunpaid');
        Route::get('salary-mail-send/{id}/{month}', 'send_salaryslip_mail')->name('salary.mailsend');
    });


    Route::get('ajax/leave-count', [SalaryGenerateController::class, 'getleave_count_from_month'])->name('ajax.getleavecount');
    Route::get('salary-details', [SalaryDetailsController::class, 'index'])->name('salary-details');;
    Route::post('export-salary-details', [SalaryDetailsController::class, 'exportSalaryDetails'])->name('export-salary-details');
});
