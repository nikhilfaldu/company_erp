<?php

use AnnualCalendar\Http\Controllers\AnnualCalenderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/annual-calendar', [AnnualCalenderController::class, 'annual_calendarview'])->name('annualcalendarview');
    Route::get('calendar-json', [AnnualCalenderController::class, 'calendar_json'])->name('calendarjson');
});