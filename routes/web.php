<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Users\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes(['register' => false]);

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('ajax/notification', [HomeController::class, 'getNotification'])->name('ajax.getnotificationlist');

    Route::get('notification', [NotificationController::class, 'index']);
    Route::post('/mark-as-read', [NotificationController::class, 'markAsNotification'])->name('markAsNotification');
});


Route::get('/proxy-image/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Access-Control-Allow-Origin' => '*',
        'Content-Type' => mime_content_type($fullPath),
    ]);
})->where('path', '.*');

Route::get('/generate-auth-token', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    $user = Auth::user();
    $token = Str::uuid()->toString();

    Cache::put("auth_token_{$token}", $user->id, now()->addMinutes(60));

    return redirect(env('FACE_URL') . "?token={$token}");
})->name('faceLogin');