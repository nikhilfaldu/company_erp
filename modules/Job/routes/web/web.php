<?php

use Illuminate\Support\Facades\Route;
use Job\Http\Controllers\JobController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('job', JobController::class);
    Route::get('jobs/{id}/download', [JobController::class, 'download'])->name('jobs.download');
});
