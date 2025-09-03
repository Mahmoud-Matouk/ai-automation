<?php

namespace App\Filament\Resources\VisitorResource\Pages;

use App\Models\Event;
use App\Models\Visitor;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Illuminate\Contracts\Support\Htmlable;
use App\Filament\Resources\VisitorResource;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use App\Filament\Resources\EventResource\RelationManagers\EventsRelationManager;

class ViewVisitor extends ViewRecord
{
    protected static string $resource = VisitorResource::class;

    public function getTitle(): Htmlable|string
    {
        return $this->record->name ?? 'No name';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make()
                    ->columns([
                        'default' => 2,
                        'md' => 4,
                    ])
                    ->schema([
                        ImageEntry::make('avatar')
                            ->hiddenLabel()
                            ->circular()
                            ->size(66)
                            ->getStateUsing(fn ($record) => $record->user?->getFilamentAvatarUrl() ?? asset(config('app.default.user'))),

                        TextEntry::make('name')
                            ->hiddenLabel()
                            ->color('primary')
                            ->icon('iconsax-bro-user')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->state(fn ($record) => $record->name ?? 'No name')
                            ->helperText(fn ($record) => $record->email ?? 'No email')
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),

                        TextEntry::make('mobile')
                            ->hiddenLabel()
                            ->color('primary')
                            ->icon('iconsax-bro-mobile')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->getStateUsing(fn ($record) => $record->user?->mobile ? '+'.$record->user?->country->dial_code.' '.$record->mobile : '--')
                            ->helperText(fn ($record) => $record->user?->country->name)
                            ->copyable()
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),

                        TextEntry::make('gender')
                            ->hiddenLabel()
                            ->color('primary')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->getStateUsing(fn ($record) => $record->user?->gender)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),
                    ]),

                Section::make('')
                    ->columns([
                        'default' => 2,
                        'md' => 2,
                    ])
                    ->schema([
                        TextEntry::make('visitors_count')
                            ->label(__('app.event.visitors'))
                            ->icon('iconsax-bro-profile-2user')
                            ->color('primary')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ])
                            ->getStateUsing(fn ($record) => Visitor::where('user_id', $record->user_id)->count()),

                        TextEntry::make('events_count')
                            ->label(__('app.event.events'))
                            ->icon('iconsax-bro-calendar')
                            ->color('primary')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ])
                            ->getStateUsing(fn ($record) => Event::where('user_id', $record->user_id)->orWhereHas('visitor', function ($query) use ($record) {
                                $query->where('user_id', $record->user_id);
                            })->count()),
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
