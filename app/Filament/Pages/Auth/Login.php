<?php

namespace App\Filament\Pages\Auth;

use App\Traits\GlobalActions;
use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    use GlobalActions;

    protected function getFormActions(): array
    {
        return [
            $this->getAuthenticateFormAction(),
            // $this->getFillAction([
            //     'email' => 'Matouk@admin.com',
            //     'password' => 'Password123',
            //     'remember' => true,
            // ]),
        ];
    }
}
