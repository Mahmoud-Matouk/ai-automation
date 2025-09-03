<?php

namespace App\Traits;

use Filament\Panel;
use App\Models\User;
use App\Enums\UserRole;

trait UserAccess
{
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole([
            UserRole::SuperAdmin,
            UserRole::Admin,
            UserRole::Author,
            UserRole::Agent,
        ]);
    }

    public function canImpersonate()
    {
        return $this->hasAdminRoles();
    }

    public function isSuper(): bool
    {
        return $this->hasRole(UserRole::SuperAdmin->value);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin->value);
    }

    public function isAgent(): bool
    {
        return $this->hasRole(UserRole::Agent->value);
    }

    public function isAuthor(): bool
    {
        return $this->hasRole(UserRole::Author->value);
    }

    public function isUser(): bool
    {
        return $this->hasRole(UserRole::User->value);
    }

    public function isFirstUser(): bool
    {
        return $this->id === User::first()->id;
    }

    public function isCurrentUser(): bool
    {
        return $this->id === auth()->user()->id;
    }

    public function hasAdminRoles(): bool
    {
        return $this->hasAnyRole(
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        );
    }

    public function canAccessUsers(): bool
    {
        return $this->isSuper() || $this->isAdmin();
    }

    // public function canAccessGeo(): bool
    // {
    //     return $this->isSuper() || $this->isAdmin();
    // }

    public function canAccessBranches(): bool
    {
        return $this->isSuper() || $this->isAdmin();
    }

    public function canAccessLeads(): bool
    {
        return $this->isSuper() || $this->isAdmin() || $this->isAgent();
    }

    public function canAccessPosts(): bool
    {
        return $this->isSuper() || $this->isAdmin() || $this->isAuthor();
    }

    public function canAccessLogs(): bool
    {
        return $this->isSuper() || $this->isAdmin();
    }

    public function canAccessEvents(): bool
    {
        return $this->isSuper() || $this->isAdmin();
    }
}
