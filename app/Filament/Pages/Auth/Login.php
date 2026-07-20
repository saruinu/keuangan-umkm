<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    protected string $view = 'filament.auth.login';

    protected function throwFailureValidationException(): never
    {
        Notification::make()
            ->title('Login Gagal')
            ->body('Email atau password yang Anda masukkan salah.')
            ->danger()
            ->persistent()
            ->send();

        $this->dispatch('login-error');

        throw ValidationException::withMessages([
            'data.email' => '',
        ]);
    }
}
