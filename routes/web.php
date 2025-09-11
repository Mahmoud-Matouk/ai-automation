<?php

use Livewire\Volt\Volt;
use App\Http\Middleware\SetTracking;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::middleware([SetTracking::class])->group(function () {
    Route::controller(HomeController::class)->group(function () {
        // Route::get('/', 'index')->name('home');
        Volt::route('/', 'web.home')->name('home');
        // Route::get('/p/{promo}', 'index')->name('promo');
        Volt::route('/p/{promo}', 'web.promo')->name('promo');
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

require __DIR__.'/auth.php';
