<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Models\Lead;
use App\Enums\LeadStatus;
use Filament\Tables\Table;
use App\Traits\GlobalActions;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\LeadResource;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Filters\SelectFilter;

class ListLeads extends ListRecords
{
    use GlobalActions;

    protected static string $resource = LeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->createAction(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn(Lead $record) => route(
                'filament.admin.resources.leads.view',
                ['record' => $record]
            ))
            ->columns([
                TextColumn::make('name')
                    ->label(__('app.input.user'))
                    ->searchable([
                        'name',
                        'mobile',
                        'email',
                    ])
                    ->toggleable(),

                TextColumn::make('email')
                    ->label(__('app.input.email'))
                    ->description(fn($record) => '+' . $record->country->dial_code . ' ' . $record->mobile)
                    ->searchable([
                        'email',
                    ])
                    ->toggleable(),

                // TextColumn::make('service.name')
                //     ->label(__('app.input.service'))
                //     ->state(fn (Lead $record) => $record->service->name ?? '--')
                //     ->searchable([
                //         'service.name',
                //     ]),

                // TextColumn::make('category.name')
                //     ->label(__('app.input.category'))
                //     ->state(fn (Lead $record) => $record->category->name ?? '--')
                //     ->searchable([
                //         'category.name',
                //     ]),

                TextColumn::make('status')
                    ->label(__('app.input.status'))
                    ->badge(fn(Lead $record) => $record->status->getLabel())
                    ->icon(fn(Lead $record) => $record->status->getIcon())
                    ->color(fn(Lead $record) => $record->status->getColor())
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label(__('app.input.time'))
                    ->since()
                    ->toggleable(),

                ImageColumn::make('agent.avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->size(36)
                    ->grow(false)
                    ->getStateUsing(fn($record) => asset($record->actions?->last()->agent->avatar) ?? asset(config('app.default.user')))
                    ->toggleable(),

                TextColumn::make('agent.name')
                    ->label(__('app.input.agent_name'))
                    ->state(fn(Lead $record) => $record->actions?->last()->agent->name ?? '--')
                    ->description(fn(Lead $record) => $record?->actions->last()->agent->email)
                    ->searchable([
                        'agent.name',
                        'agent.mobile',
                        'agent.email',
                    ])
                    ->toggleable(),
            ])
            ->filtersTriggerAction($this->filtersTriggerAction())
            ->filters([
                SelectFilter::make('status')
                    ->label(__('app.input.status'))
                    ->placeholder(__('app.input.status'))
                    ->options(LeadStatus::toSelectArray()),

                $this->trashedFilter(),
            ])->actions([
                    $this->tableDeleteAction()
                        ->hidden(fn($record) => $record->trashed()),

                    $this->tableRestoreAction()
                        ->visible(fn($record) => $record->trashed()),

                    $this->tableForceDeleteAction()
                        ->visible(fn($record) => $record->trashed()),
                ])
            ->bulkActions([
                $this->tableRestoreBulkAction(),
                $this->tableDeleteBulkAction(),
            ]);
    }
}
