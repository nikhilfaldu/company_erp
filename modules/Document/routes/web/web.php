<?php

use Document\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('documents', DocumentController::class);
    Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('documents/store', [DocumentController::class, 'store'])->name('documents.store');
    Route::delete('documents/{documentid}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('documents/{id}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('inactive-documents/{id}/view', [DocumentController::class, 'viewInactiveDocument'])->name('inactive-documents.view');
    Route::get('inactive-documents/{id}/download', [DocumentController::class, 'downloadInactiveDocument'])->name('inactive-documents.download');
    Route::delete('inactive-documents/{id}', [DocumentController::class, 'destroyInactiveDocument'])->name('inactive-documents.destroy');
});
