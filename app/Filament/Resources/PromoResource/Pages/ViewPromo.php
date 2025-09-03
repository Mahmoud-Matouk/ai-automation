<?php

namespace App\Filament\Resources\PromoResource\Pages;

use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\PromoResource;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use App\Filament\Resources\EventResource\RelationManagers\EventsRelationManager;

class ViewPromo extends ViewRecord
{
    protected static string $resource = PromoResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('')
                    ->columns([
                        'xs' => 1,
                        'sm' => 3,
                        'xl' => 3,
                    ])
                    ->schema([
                        TextEntry::make('name')
                            ->hiddenLabel()
                            ->icon('iconsax-two-card-receive')
                            ->helperText(fn ($record) => $record->code)
                            ->color('primary')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),

                        TextEntry::make('visitors_count')
                            ->label(__('app.event.visitors'))
                            ->icon('iconsax-bro-profile-2user')
                            ->color('primary')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ])
                            ->getStateUsing(fn ($record) => $record->visitors()->count()),

                        TextEntry::make('events_count')
                            ->label(__('app.event.events'))
                            ->icon('iconsax-bro-calendar')
                            ->color('primary')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ])
                            ->getStateUsing(fn ($record) => $record->events()->count()),
                    ]),
            ]);
    }

    public function getRelationManagers(): array
    {
        return [
            EventsRelationManager::class,
        ];
    }
}
