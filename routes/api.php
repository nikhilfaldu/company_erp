<?php

use Career\Http\Controllers\CareerController;
use ERPSchools\Http\Controllers\ERPSchoolsController;
use FaceAttendance\Http\Controllers\FaceAttendanceController;
use RanndassEnquiry\Http\Controllers\RanndassEnquiryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Job\Http\Controllers\JobController;
use Users\Http\Controllers\UsersController;
use Users\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('jobs', [JobController::class, 'getAllJobs'])->middleware('career.key');
Route::get('jobs/{id}', [JobController::class, 'getJobsById'])->middleware('career.key');
Route::post('save-career-details', [CareerController::class, 'storeAPI'])->middleware('career.key');

Route::post('ranndass-enquiry-store', [RanndassEnquiryController::class, 'storeAPI']);

Route::get('face-attendance/check', [FaceAttendanceController::class, 'check'])->name('face-attendance.check');
Route::post('face-attendance/store', [FaceAttendanceController::class, 'store']);
Route::put('face-attendance/update', [FaceAttendanceController::class, 'update'])->name('face-attendance.update');

Route::get('/validate-token', [UsersController::class, 'validateTokenForFace']);