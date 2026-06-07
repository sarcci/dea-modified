<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IgroornoPodracjeController;
use App\Http\Controllers\EtnickiPredelController;
use App\Http\Controllers\DosieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TipController;
use App\Http\Middleware\EnsureUserHasRole;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
    Route::view('/unauthorized', 'unauthorized');

    Route::resource('podracja', IgroornoPodracjeController::class)
        ->parameters(['podracja' => 'podracje'])
        ->middleware(EnsureUserHasRole::class.':admin,editor');
    Route::resource('predeli', EtnickiPredelController::class)
        ->parameters(['predeli' => 'predel'])
        ->middleware(EnsureUserHasRole::class.':admin,editor');
    Route::resource('dosieja', DosieController::class)
        ->parameters(['dosieja' => 'dosie'])
        ->middleware(EnsureUserHasRole::class.':admin,editor');
    Route::resource('tipovi', TipController::class)
        ->parameters(['tipovi' => 'tip'])
        ->middleware(EnsureUserHasRole::class.':admin,editor');

    Route::get('/users', [UserController::class, 'index'])
        ->middleware(EnsureUserHasRole::class . ':admin');
    
    Route::put('/users/{user}/set-as', [UserController::class, 'setAs'])
        ->name('users.setAs')
        ->middleware(EnsureUserHasRole::class . ':admin');

});

require __DIR__.'/settings.php';
