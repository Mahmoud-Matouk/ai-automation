<?php

namespace App\Traits;

use Filament\Panel;
use App\Enums\UserRole;

trait UserAccess
{
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole([
            UserRole::SuperAdmin,
            UserRole::Admin,
            UserRole::Support,
            UserRole::Author,
        ]);
    }

    // public function canImpersonate(): bool
    // {
    //     return $this->isSuper();
    // }

    public function isSuper(): bool
    {
        return $this->hasRole(UserRole::SuperAdmin->value);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin->value);
    }

    public function isSupport(): bool
    {
        return $this->hasRole(UserRole::Support->value);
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
        return $this->isSuper() || $this->isAdmin() || $this->isSupport();
    }

    public function canAccessPosts(): bool
    {
        return $this->isSuper() || $this->isAdmin() || $this->isAuthor();
    }
}
