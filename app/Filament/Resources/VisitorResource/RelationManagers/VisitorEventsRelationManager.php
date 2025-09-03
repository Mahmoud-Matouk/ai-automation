<?php

namespace App\Filament\Resources\VisitorResource\RelationManagers;

use Filament\Tables;
use App\Enums\EventType;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\RelationManagers\RelationManager;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class VisitorEventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    protected static ?string $title = null;

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('app.event.events'))
            ->modifyQueryUsing(function (Builder $query) {
                if ($this->ownerRecord->user_id) {
                    return $query->orWhereHas('visitor', function ($query) {
                        $query->where('user_id', $this->ownerRecord->user_id);
                    })->latest();
                }

                return $query->latest();
            })
            ->columns([
                ImageColumn::make('visitor.user.avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->size(36)
                    ->grow(false)
                    ->getStateUsing(fn ($record) => $record->visitor?->user?->getFilamentAvatarUrl() ?? asset(config('app.default.user'))),

                TextColumn::make('visitor.name')
                    ->label(__('app.input.name'))
                    ->limit(30)
                    ->state(fn ($record) => $record->visitor?->name ?? __('app.event.no_name'))
                    ->description(fn ($record) => $record->visitor?->mobile ?? __('app.event.no_mobile'))
                    ->searchable(),

                TextColumn::make('type')
                    ->label(__('app.event.type'))
                    ->badge()
                    ->searchable(),

                TextColumn::make('path')
                    ->label(__('app.event.path'))
                    ->limit(15)
                    ->copyable()
                    ->description(fn ($record) => $record->transAction($record->action))
                    ->tooltip(fn ($record) => url($record->path))
                    ->copyableState(fn ($record) => url($record->path)),

                TextColumn::make('promo')
                    ->label(__('app.event.promo'))
                    ->color('gray')
                    ->badge(fn ($record) => $record->promo)
                    ->state(fn ($record) => $record->promo ?? '...')
                    ->searchable(),

                TextColumn::make('utm_source')
                    ->label(__('app.event.source_medium'))
                    ->color('gray')
                    ->badge(fn ($record) => $record->utm_source)
                    ->state(fn ($record) => $record->utm_source ?? '...')
                    ->description(fn ($record) => $record->utm_medium ?? '...')
                    ->searchable(),

                TextColumn::make('utm_campaign')
                    ->label(__('app.event.campaign'))
                    ->color('gray')
                    ->badge(fn ($record) => $record->utm_campaign)
                    ->state(fn ($record) => $record->utm_campaign ?? '...')
                    ->description(fn ($record) => $record->utm_content ?? '...')
                    ->searchable(),

                TextColumn::make('device')
                    ->label(__('app.event.device'))
                    ->state(fn ($record) => $record->device.' ('.$record->platform.')')
                    ->description(fn ($record) => $record->ip.' '.$record->browser),

                TextColumn::make('created_at')
                    ->since()
                    ->label(__('app.event.time'))
                    ->icon(fn ($record) => $record->is_mobile ? 'iconsax-two-mobile' : 'iconsax-bro-monitor')
                    ->description(fn ($record) => $record->is_mobile ? __('app.event.mobile') : __('app.event.desktop')),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('app.event.type'))
                    ->native(false)
                    ->multiple()
                    ->options(EventType::class)
                    ->searchable(),

                SelectFilter::make('is_mobile')
                    ->label(__('app.event.device'))
                    ->options([
                        1 => __('app.event.mobile'),
                        0 => __('app.event.desktop'),
                    ]),

                DateRangeFilter::make('created_at')
                    ->label(__('app.action.date_range'))
                    ->setAutoApplyOption()
                    ->withIndicator()
                    ->placeholder(__('app.action.date_range'))
                    ->useRangeLabels(),
            ], Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(3);
    }
}
