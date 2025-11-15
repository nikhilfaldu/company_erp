<?php

use Illuminate\Support\Facades\Route;
use FaceAttendance\Http\Controllers\FaceAttendanceController;

Route::middleware(['web', 'auth'])->namespace('FaceAttendance\Http\Controllers')->group(function () {
    Route::resource('faceAttendances', FaceAttendanceController::class);
    Route::get('faceAttendances/{id}/download', [FaceAttendanceController::class, 'download'])->name('faceAttendances.download');
    Route::post('faceAttendances/calculate', [FaceAttendanceController::class, 'calculate'])->name('faceAttendances.calculate');
});
