<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Enums\EventType;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Enums\FiltersLayout;
use App\Filament\Resources\EventResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->latest())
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
                    ->description(fn ($record) => $record->visitor?->user ? '+'.$record->visitor?->user?->country?->dial_code.' '.$record->visitor?->user?->mobile : __('app.event.no_mobile'))
                    ->searchable(),

                TextColumn::make('type')
                    ->label(__('app.event.type'))
                    ->badge()
                    ->description(fn ($record) => $record->city)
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
            ], FiltersLayout::AboveContent)
            ->filtersFormColumns(3);
    }
}
