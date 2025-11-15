<?php

use Illuminate\Support\Facades\Route;
use Users\Http\Controllers\UsersController;
use Users\Models\User;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('users', UsersController::class);

    Route::put('users/{user}/updatePersonalDetails', [UsersController::class, 'updatePersonalDetails'])->name('users.updatePersonalDetails');
    Route::put('users/{user}/updateAbout', [UsersController::class, 'updateAbout'])->name('users.updateAbout');
    Route::put('users/{user}/updateContactDetails', [UsersController::class, 'updateContactDetails'])->name('users.updateContactDetails');
    Route::put('users/{user}/updateEducationalDetails', [UsersController::class, 'updateEducationalDetails'])->name('users.updateEducationalDetails');
    Route::put('users/{user}/updateProfessionalDetails', [UsersController::class, 'updateProfessionalDetails'])->name('users.updateProfessionalDetails');
    Route::put('users/{user}/updateSalaryDetails', [UsersController::class, 'updateSalaryDetails'])->name('users.updateSalaryDetails');
    Route::put('users/{user}/updateEPFDetails', [UsersController::class, 'updateEPFDetails'])->name('users.updateEPFDetails');
    Route::delete('users/deleteEducationDetail/{id}', [UsersController::class, 'deleteEducationDetail'])->name('users.deleteEducationDetail');
    Route::get('/user-details/{id}', [UsersController::class, 'usersDetails'])->name('users.userDetails');
    Route::get('/inactive-user-details/{id}', [UsersController::class, 'inactiveUserDetails'])->name('users.inactiveUserDetails');
    Route::post('users/{id}/inactive-details', [UsersController::class, 'storeInactiveUserDetails'])->name('users.storeInactiveUserDetails');
    Route::post('users/inactive-documents/{documentId}/update', [UsersController::class, 'updateInactiveDocument'])->name('users.inactive-documents.update');
    Route::post('/add-user-shifts/{user_id}', [UsersController::class, 'addUserShifts'])->name('addUserShifts');

});

Route::middleware(['web', 'auth'])->prefix('users')->name('users.')->group(function () {
    Route::get('/block/{user}', [UsersController::class, 'blockUnblock'])->name('blockUnblock');
    Route::post('/blockunblock/{user}', [UsersController::class, 'blockUnblockStatus'])->name('blockUnblockStatus');
    Route::get('/ajax/list', [UsersController::class, 'getuserlist'])->name('ajax.getlist');
    Route::post('/add-shifts/{user}', [UsersController::class, 'addUserShifts'])->name('addShifts');
    Route::post('/export', [UsersController::class, 'exportUsers'])->name('export');
});
