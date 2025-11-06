<?php

namespace App\Models;

use App\Enums\Gender;
use App\Traits\UserAccess;
use App\Traits\UserActions;
use Illuminate\Support\Str;
use App\Traits\GlobalActions;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Storage;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Notifications\Notifiable;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Althinect\FilamentSpatieRolesPermissions\Concerns\HasSuperAdmin;
use Rappasoft\LaravelAuthenticationLog\Traits\AuthenticationLoggable;
use TomatoPHP\FilamentLanguageSwitcher\Traits\InteractsWithLanguages;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    use AuthenticationLoggable,
        GlobalActions,
        HasFactory,
        HasRoles,
        HasSuperAdmin,
        HasUlids,
        InteractsWithLanguages,
        Notifiable,
        SoftDeletes,
        UserAccess,
        UserActions;

    protected $hidden = ['password', 'remember_token'];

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
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/'.$this->avatar);
        }

        return asset($this->avatar);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function scopeSortByRole(Builder $query, $direction = 'asc'): Builder
    {
        return $query->select('users.*')
            ->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->groupBy('users.id')
            ->orderBy(DB::raw('ISNULL(MIN(roles.id))'), 'asc')
            ->orderBy(DB::raw('MIN(roles.id)'), $direction);
    }
}
