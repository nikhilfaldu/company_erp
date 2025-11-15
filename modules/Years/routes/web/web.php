<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Years\Http\Controllers\YearsController;

Route::middleware(['web', 'auth'])->group(function () {

    Route::controller(YearsController::class)->group(function () {
        Route::resource('years', YearsController::class);
        Route::post('years/change-status/{id}', 'activeYear')->name('years.active');
    });

    Route::get('/change-year/{year_id}', [HomeController::class, 'changeYear'])->name('changeYear');
});
