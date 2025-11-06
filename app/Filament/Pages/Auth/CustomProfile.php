<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use Filament\Forms\Form;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;

class CustomProfile extends BaseEditProfile
{
    public ?string $localeRedirectUrl = null;

    protected ?string $maxWidth = '5xl';

    public function form(Form $form): Form
    {
        return $form
            ->schema(User::getEditUserForm());
    }
}
