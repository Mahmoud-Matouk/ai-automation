<?php

namespace App\Filament\Resources;

use App\Models\Event;
use Filament\Resources\Resource;
use App\Filament\Resources\EventResource\Pages;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'iconsax-lin-hierarchy';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->canAccessEvents();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) auth()->user()?->canAccessEvents();
    }

    public static function getModelLabel(): string
    {
        return __('app.dashboard.title.event');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.dashboard.title.event');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.dashboard.title.event');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
        ];
    }
}
