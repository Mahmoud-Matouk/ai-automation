<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasDescription;

enum UserRole: string implements HasLabel, HasDescription
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Support = 'support';
    case Agent = 'agent';
    case Author = 'author';
    case User = 'user';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => __('user.role.super_admin'),
            self::Admin => __('user.role.admin'),
            self::Support => __('user.role.support'),
            self::Agent => __('user.role.agent'),
            self::Author => __('user.role.author'),
            self::User => __('user.role.user'),
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::SuperAdmin => __('user.role.super_admin_description'),
            self::Admin => __('user.role.admin_description'),
            self::Support => __('user.role.support_description'),
            self::Agent => __('user.role.agent_description'),
            self::Author => __('user.role.author_description'),
            self::User => __('user.role.user_description'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::SuperAdmin => 'red',
            self::Admin => 'red',
            self::Support => 'yellow',
            self::Agent => 'gray',
            self::Author => 'purple',
            self::User => 'default',
        };
    }

    public static function getAdminPanelRole(): array
    {
        return [
            self::SuperAdmin,
            self::Admin,
            self::Support,
            self::Agent,
            self::Author,
            self::User,
        ];
    }
}
