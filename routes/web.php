<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\PostController;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [PostController::class, 'index'])->name('dashboard');

    Route::redirect('settings', 'settings/profile');

    // sidebar が参照する settings.* のルート名に統一
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            (Features::canManageTwoFactorAuthentication()
                && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'))
                ? ['password.confirm']
                : []
        )
        ->name('settings.two-factor');

    Route::resource('post', PostController::class);
});


require __DIR__.'/auth.php';
