<?php

use Circulars\Http\Controllers\CircularController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('circulars', CircularController::class);
    Route::get('circulars/{id}/download', [CircularController::class, 'download'])->name('circulars.download');
});
