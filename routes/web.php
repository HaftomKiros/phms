<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/login');
});

// Named fallback so the auth middleware's default redirect resolves.
Route::get('/login', fn () => redirect('/admin/login'))->name('login');
