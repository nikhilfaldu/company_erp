<?php

use Event\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('event', EventController::class);
    Route::post('export-event', [EventController::class, 'exportEvent'])->name('export-event');
});
