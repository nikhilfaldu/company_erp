<?php

use ERPSchools\Http\Controllers\ERPSchoolsController;
use ERPSchools\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('erp-schools', ERPSchoolsController::class);
    Route::resource('invoice', InvoiceController::class);

    Route::post('export-erp-schools', [ERPSchoolsController::class, 'exportERPSchools'])->name('export-ERPSchools');

    Route::put('erp-schools/{user}/updateContactDetails', [ERPSchoolsController::class, 'updateContactDetails'])->name('erpSchools.updateContactDetails');

    Route::put('erp-schools/{user}/update', [ERPSchoolsController::class, 'updateSchoolDetails'])->name('erpSchools.updateSchoolDetails');

    Route::get('school-deployment-details/{id}', [ERPSchoolsController::class, 'getSchoolDeploymentDetails'])->name('erpSchools.getDeployment');
    
    Route::post('renewals-date/{id}', [ERPSchoolsController::class, 'storeRenewalsDate'])->name('erpSchools.storeRenewalsDate');
    Route::delete('/renewals/{id}', [ERPSchoolsController::class, 'deleteRenewalsDate'])->name('erpSchools.deleteRenewalsDate');

    Route::get('school-invoice/{id}', [ERPSchoolsController::class, 'schoolInvoice'])->name('erpSchools.schoolInvoice');

    Route::get('/invoice/index/{school_id?}', [InvoiceController::class, 'index'])->name('invoice.index');
    Route::get('/invoice/create/{school_id?}', [InvoiceController::class, 'create'])->name('invoice.create');
    Route::post('/invoice/store', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::get('/invoice/{id}/edit', [InvoiceController::class, 'edit'])->name('invoice.edit');
});
