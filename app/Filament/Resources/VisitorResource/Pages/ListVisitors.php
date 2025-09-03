<?php

namespace App\Filament\Resources\VisitorResource\Pages;

use App\Models\Visitor;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\VisitorResource;

class ListVisitors extends ListRecords
{
    protected static string $resource = VisitorResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->latest())
            ->recordUrl(function (Visitor $record) {
                return ViewVisitor::getUrl(['record' => $record]);
            })
            ->columns([
                ImageColumn::make('user.avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->size(36)
                    ->grow(false)
                    ->getStateUsing(fn($record) => $record->user?->getFilamentAvatarUrl() ?? asset(config('app.default.user'))),

                TextColumn::make('name')
                    ->label(__('app.input.name'))
                    ->limit(30)
                    ->state(fn($record) => $record->name ?? 'No name')
                    ->description(fn($record) => $record->mobile ?? 'No mobile')
                    ->searchable(),

                TextColumn::make('promo')
                    ->label(__('app.event.promo'))
                    ->color('gray')
                    ->badge(fn($record) => $record->promo)
                    ->state(fn($record) => $record->promo ?? '...')
                    ->searchable(),

                TextColumn::make('utm_source')
                    ->label(__('app.event.source_medium'))
                    ->color('gray')
                    ->badge(fn($record) => $record->utm_source)
                    ->state(fn($record) => $record->utm_source ?? '...')
                    ->description(fn($record) => $record->utm_medium ?? '...')
                    ->searchable(),

                TextColumn::make('utm_campaign')
                    ->label(__('app.event.campaign'))
                    ->color('gray')
                    ->badge(fn($record) => $record->utm_campaign)
                    ->state(fn($record) => $record->utm_campaign ?? '...')
                    ->description(fn($record) => $record->utm_content ?? '...')
                    ->searchable(),

                TextColumn::make('events_count')
                    ->label(__('app.event.interactions'))
                    ->counts('events'),

                TextColumn::make('created_at')
                    ->since()
                    ->label(__('app.input.created_at')),
            ])
            ->filters([
                SelectFilter::make('has_user')
                    ->label(__('app.event.filters.has_user'))
                    ->options([
                        1 => __('app.yes'),
                        0 => __('app.no'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn(Builder $query, $value): Builder => $query->where('user_id', $value ? '!=' : '=', null)
                        );
                    }),
            ]);
    }
}
