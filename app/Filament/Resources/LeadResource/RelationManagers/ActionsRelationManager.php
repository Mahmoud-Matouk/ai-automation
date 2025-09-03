<?php

namespace App\Filament\Resources\LeadResource\RelationManagers;

use App\Enums\LeadStatus;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Resources\RelationManagers\RelationManager;

class ActionsRelationManager extends RelationManager
{
    protected static string $relationship = 'actions';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('app.status.status'))
            ->modifyQueryUsing(fn (Builder $query) => $query->latest())
            ->columns([
                ImageColumn::make('app.input.avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->size(36)
                    ->grow(false)
                    // ->getStateUsing(fn($record) => asset($record->agent?->avatar) ?? asset(config('app.default.user'))),
                    ->getStateUsing(fn ($record) => $record->agent?->getFilamentAvatarUrl() ?? asset(config('app.default.user'))),

                TextColumn::make('agent')
                    ->label(__('app.input.agent'))
                    ->state(fn ($record) => $record->agent?->name ?? '--'),

                TextColumn::make('to_status')
                    ->label(__('app.status.status'))
                    ->badge(fn ($record) => $record->to_status->getLabel()),

                TextColumn::make('comment')
                    ->label(__('app.action.comment_title'))
                    ->state(fn ($record) => $record->comment ?? '--'),

                TextColumn::make('created_at')
                    ->label(__('app.action.created_at'))
                    ->since(),
            ])
            ->headerActions([
                Action::make('follow')
                    ->label(__('app.action.follow'))
                    ->outlined()
                    ->form([
                        TextInput::make('comment')
                            ->autofocus()
                            ->required()
                            ->maxLength(150)
                            ->label(__('app.action.follow_comment'))
                            ->placeholder(__('app.action.follow_hint')),
                    ])
                    ->modalWidth('sm')
                    ->color('warning')
                    ->action(function (array $data) {
                        $this->ownerRecord->actions()->create([
                            'lead_id' => $this->ownerRecord->id,
                            'from_status' => $this->ownerRecord->status,
                            'to_status' => $status = LeadStatus::Follow,
                            'comment' => $data['comment'],
                            'agent_id' => auth()->id(),
                        ]);

                        $this->ownerRecord->update([
                            'status' => $status,
                        ]);
                    }),

                Action::make('done')
                    ->disabled(fn () => $this->ownerRecord->status === LeadStatus::Done)
                    ->label(__('app.action.done'))
                    ->outlined()
                    ->form([
                        TextInput::make('comment')
                            ->autofocus()
                            ->maxLength(150)
                            ->label(__('app.action.done_comment'))
                            ->placeholder(__('app.action.done_hint')),
                    ])
                    ->modalWidth('sm')
                    ->color('success')
                    ->action(function (array $data) {
                        $this->ownerRecord->actions()->create([
                            'lead_id' => $this->ownerRecord->id,
                            'from_status' => $this->ownerRecord->status,
                            'to_status' => $status = LeadStatus::Done,
                            'comment' => $data['comment'],
                            'agent_id' => auth()->id(),
                        ]);

                        $this->ownerRecord->update([
                            'status' => $status,
                        ]);
                    }),

                Action::make('close')
                    ->disabled(fn () => $this->ownerRecord->status === LeadStatus::Closed)
                    ->label(__('app.action.close'))
                    ->outlined()
                    ->form([
                        TextInput::make('comment')
                            ->autofocus()
                            ->required()
                            ->minLength(3)
                            ->maxLength(150)
                            ->label(__('app.action.closed_comment'))
                            ->placeholder(__('app.action.closed_hint')),
                    ])
                    ->modalWidth('sm')
                    ->color('danger')
                    ->action(function (array $data) {
                        $this->ownerRecord->actions()->create([
                            'lead_id' => $this->ownerRecord->id,
                            'from_status' => $this->ownerRecord->status,
                            'to_status' => $status = LeadStatus::Closed,
                            'comment' => $data['comment'],
                            'agent_id' => auth()->id(),
                        ]);

                        $this->ownerRecord->update([
                            'status' => $status,
                        ]);
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
