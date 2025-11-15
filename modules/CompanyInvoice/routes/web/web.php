<?php

use CompanyInvoice\Http\Controllers\CompanyInvoiceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('company-invoice', CompanyInvoiceController::class);

    Route::get('/company-invoice/create', [CompanyInvoiceController::class, 'create'])->name('company-invoice.create');
    Route::post('/company-invoice/store', [CompanyInvoiceController::class, 'store'])->name('company-invoice.store');
    Route::get('/company-invoice/{id}/edit', [CompanyInvoiceController::class, 'edit'])->name('company-invoice.edit');
    Route::get('/company-invoice/InvoiceSlip/{id}', [CompanyInvoiceController::class, 'companyInvoiceSlip'])->name('company-invoice.companyInvoiceSlip');
    Route::delete('/company-invoice/deleteAmountDetail/{id}', [CompanyInvoiceController::class, 'deleteInvoiceAmountDetail'])->name('company-invoice.deleteInvoiceAmountDetail');
    Route::post('export-company-invoice', [CompanyInvoiceController::class, 'exportcompanyInvoice'])->name('export-company-invoice');
});
