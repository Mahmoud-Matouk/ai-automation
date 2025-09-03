<?php

namespace App\Filament\Resources\PromoResource\Pages;

use Filament\Tables\Table;
use App\Traits\GlobalActions;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\PromoResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PromoResource\Forms\PromoForm;

class ListPromos extends ListRecords
{
    use GlobalActions;

    protected static string $resource = PromoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->createAction(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->latest())
            ->columns([
                TextColumn::make('name')
                    ->label(__('app.input.name'))
                    ->searchable(),

                TextColumn::make('code')
                    ->label(__('app.input.code'))
                    ->color('gray')
                    ->badge()
                    ->searchable(),

                TextColumn::make('visitors_count')
                    ->label(__('app.event.visitors'))
                    ->counts('visitors'),

                TextColumn::make('events_count')
                    ->label(__('app.event.interactions'))
                    ->counts('events'),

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

                TextColumn::make('created_at')
                    ->since()
                    ->label(__('app.input.created_at')),
            ])
            ->filtersTriggerAction($this->filtersTriggerAction())
            ->filters([
                $this->dateRangeFilter('created_at'),
                $this->trashedFilter(),
            ])
            ->actions([
                $this->tableEditAction()
                    ->form(PromoForm::getForm()),
                $this->tableCopyAction(),
                $this->tableDeleteAction()->hidden(fn ($record) => $record->trashed()),
                $this->tableRestoreAction()->visible(fn ($record) => $record->trashed()),
                $this->tableForceDeleteAction()->visible(fn ($record) => $record->trashed()),
            ])
            ->bulkActions([
                $this->tableRestoreBulkAction(),
                $this->tableDeleteBulkAction(),
            ]);
    }
}
