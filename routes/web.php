<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/login');
});

// Named fallback so the auth middleware's default redirect resolves.
Route::get('/login', fn () => redirect('/admin/login'))->name('login');

Route::middleware(['auth', 'web'])->group(function () {
    Route::get('/exit-press', \App\Http\Controllers\ExitPressController::class)->name('exit-press');
    Route::get('/switch-press/{press}', \App\Http\Controllers\SwitchPressController::class)->name('switch-press');
});
