<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as FilamentLogin;

class Login extends FilamentLogin
{
    protected string $view = 'filament.auth.login';
}
