<?php

use Holiday\Http\Controllers\HolidayController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('holiday', HolidayController::class);
    Route::post('export-holiday', [HolidayController::class, 'exportHolidays'])->name('export-holiday');
});
