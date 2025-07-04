<?php

namespace App\Models;

use Filament\Panel;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\Country;
use App\Traits\UserAccess;
use App\Traits\UserActions;
use Illuminate\Support\Str;
use App\Traits\GlobalActions;
use Spatie\Sluggable\SlugOptions;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Althinect\FilamentSpatieRolesPermissions\Concerns\HasSuperAdmin;
use TomatoPHP\FilamentLanguageSwitcher\Traits\InteractsWithLanguages;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    use HasUlids,
        HasFactory,
        Notifiable,
        SoftDeletes,
        InteractsWithLanguages,
        HasRoles,
        HasSuperAdmin,
        UserActions,
        GlobalActions,
        UserAccess;

    protected $hidden = ['password', 'remember_token',];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'gender' => Gender::class,
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('username');
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn(string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return asset($this->avatar) ?? null;
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
