<?php

namespace App\Filament\Resources;

use App\Models\Visitor;
use Filament\Resources\Resource;
use App\Filament\Resources\VisitorResource\Pages;

class VisitorResource extends Resource
{
    protected static ?string $model = Visitor::class;

    protected static ?string $navigationIcon = 'iconsax-lin-user-octagon';

    protected static ?int $navigationSort = 2;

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
        return __('app.dashboard.title.visitor');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.dashboard.title.visitor');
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
            'index' => Pages\ListVisitors::route('/'),
            'view' => Pages\ViewVisitor::route('/{record}'),
            // 'user' => Pages\ViewUser::route('/{record}/user'),
        ];
    }
}
