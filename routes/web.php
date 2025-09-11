<?php

use Livewire\Volt\Volt;
use App\Http\Middleware\SetTracking;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

<<<<<<< Updated upstream
=======
<<<<<<< HEAD
Route::middleware([SetTracking::class])
    ->group(function () {
        Route::controller(HomeController::class)->group(function () {
            Route::redirect('/', '/landing')->name('home');
            Route::get('/p/{promo}', 'index')->name('promo');
        });
=======
>>>>>>> Stashed changes
Route::middleware([SetTracking::class])->group(function () {
    Route::controller(HomeController::class)->group(function () {
        // Route::get('/', 'index')->name('home');
        Volt::route('/', 'web.home')->name('home');
        // Route::get('/p/{promo}', 'index')->name('promo');
        Volt::route('/p/{promo}', 'web.promo')->name('promo');
<<<<<<< Updated upstream
=======
>>>>>>> c8dcc636f3421cbcce8bdb4bcd0412a1c154a2f7
>>>>>>> Stashed changes
    });
});

Route::view('dashboard', 'pages.dash.dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});
<<<<<<< Updated upstream
=======

Route::view('/landing', 'landing-page')->name('landing');

Route::view('/services', 'services')->name('services');
>>>>>>> Stashed changes

require __DIR__.'/auth.php';
