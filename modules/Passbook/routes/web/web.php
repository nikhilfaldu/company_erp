<?php

use Circulars\Http\Controllers\CircularController;
use Illuminate\Support\Facades\Route;
use Passbook\Http\Controllers\PassbookController;

Route::middleware(['web', 'auth'])->group(function () {
Route::get('/passbook', [PassbookController::class, 'index'])->name('passbook');
Route::post('/export-passbook', [PassbookController::class, 'exportPassbook'])->name('export-passbook');
});
