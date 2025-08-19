<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Filament\Resources\LeadResource\RelationManagers\ActionsRelationManager;
use App\Models\Lead;
use Filament\Resources\Resource;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'iconsax-bro-people';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->canAccessLeads();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) auth()->user()?->canAccessLeads();
    }

    public static function getNavigationBadge(): ?string
    {
        return Lead::count();
    }

    public static function getNavigationBadgeColor(): string | array | null
    {
        return 'primary';
    }

    public static function getModelLabel(): string
    {
        return __('dashboardTitle.lead.title');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboardTitle.lead.title');
    }

    public static function getRelations(): array
    {
        return [
            ActionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'view' => Pages\ViewLead::route('/{record}'),
        ];
    }
}
