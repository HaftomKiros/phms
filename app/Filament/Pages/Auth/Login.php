<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class Login extends BaseLogin
{
    // Use our custom view that wraps Filament's login form in a branded layout.
    protected string $view = 'filament.pages.auth.login';
}
