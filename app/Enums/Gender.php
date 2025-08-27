<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Gender: string implements HasColor, HasIcon, HasLabel
{
    case Male = 'Male';
    case Female = 'Female';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Male => __('user.gender.male'),
            self::Female => __('user.gender.female')
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Male => 'iconsax-bro-man',
            self::Female => 'iconsax-bro-woman'
        };
    }

    public function getColor(): ?string
    {
        return match ($this) {
            self::Male => 'primary',
            self::Female => 'secondary'
        };
    }

    public static function all(): array
    {
        return collect(self::cases())->map(fn ($item) => [
            'value' => $item->value,
            'label' => self::from($item->value)->getLabel(),
            'icon' => self::from($item->value)->getIcon(),
            'color' => self::from($item->value)->getColor(),
        ])->toArray();
    }

    public static function toSelectArray(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($item) => [
            $item->value => self::from($item->value)->getLabel(),
        ])->toArray();
    }
}
