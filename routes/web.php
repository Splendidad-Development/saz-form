<?php

use App\Http\Controllers\HcpRegistrationController;
use App\Http\Controllers\RegistrationExportController;
use App\Http\Middleware\EnsureExportIsUnlocked;
use Illuminate\Support\Facades\Route;

Route::get('/', [HcpRegistrationController::class, 'create'])->name('home');
Route::post('/register', [HcpRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registration.store');
Route::get('/thank-you', [HcpRegistrationController::class, 'success'])->name('registration.success');

Route::prefix('export')->name('export.')->group(function () {
    Route::get('/', [RegistrationExportController::class, 'show'])->name('show');
    Route::post('/unlock', [RegistrationExportController::class, 'unlock'])
        ->middleware('throttle:5,1')
        ->name('unlock');
    Route::post('/lock', [RegistrationExportController::class, 'lock'])->name('lock');
    Route::get('/download', [RegistrationExportController::class, 'download'])
        ->middleware(EnsureExportIsUnlocked::class)
        ->name('download');
});
