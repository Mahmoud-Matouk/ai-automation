<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum EventType: string implements HasIcon, HasLabel
{
    case Event = 'event';
    case New = 'new';
    case Click = 'click';
    case View = 'view';
    case Visit = 'visit';
    case Signup = 'signup';
    case Register = 'register';
    case Login = 'login';

    case Whatsapp = 'whatsapp';
    case Call = 'call';
    case Email = 'email';
    case Map = 'map';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Event => __('app.event.types.event'),
            self::New => __('app.event.types.new'),
            self::Click => __('app.event.types.click'),
            self::View => __('app.event.types.view'),
            self::Visit => __('app.event.types.visit'),
            self::Signup => __('app.event.types.signup'),
            self::Register => __('app.event.types.register'),
            self::Login => __('app.event.types.login'),
            self::Whatsapp => __('app.event.types.whatsapp'),
            self::Call => __('app.event.types.call'),
            self::Email => __('app.event.types.email'),
            self::Map => __('app.event.types.map'),
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Event => 'heroicon-o-bolt',
            self::New => 'heroicon-o-sparkles',
            self::Click => 'heroicon-o-cursor-arrow-rays',
            self::View => 'heroicon-o-eye',
            self::Visit => 'heroicon-o-arrow-right-circle',
            self::Signup => 'heroicon-o-user-plus',
            self::Register => 'heroicon-o-user-circle',
            self::Login => 'heroicon-o-key',
            self::Whatsapp => 'heroicon-o-chat-bubble-left-ellipsis',
            self::Call => 'heroicon-o-phone',
            self::Email => 'heroicon-o-envelope',
            self::Map => 'heroicon-o-map-pin',
        };
    }
}
