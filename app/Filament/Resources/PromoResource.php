<?php

namespace App\Filament\Resources;

use App\Models\Promo;
use Filament\Resources\Resource;
use App\Filament\Resources\PromoResource\Pages;

class PromoResource extends Resource
{
    protected static ?string $model = Promo::class;

    protected static ?string $navigationIcon = 'iconsax-two-card-receive';

    protected static ?int $navigationSort = 3;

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
        return __('app.dashboard.title.promo');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.dashboard.title.promo');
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
            'index' => Pages\ListPromos::route('/'),
            'create' => Pages\CreatePromo::route('/create'),
            'view' => Pages\ViewPromo::route('/{record}'),
        ];
    }
}
