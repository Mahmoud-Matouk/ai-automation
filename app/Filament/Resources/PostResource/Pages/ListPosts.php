<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Enums\PostStatus;
use Filament\Tables\Table;
use App\Traits\GlobalActions;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\PostResource;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use App\Filament\Resources\PostResource\Widgets\PostChartWidget;
use App\Filament\Resources\PostResource\Widgets\PostStatsWidget;

class ListPosts extends ListRecords
{
    use ExposesTableToWidgets, GlobalActions;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->createAction(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PostStatsWidget::class,
            PostChartWidget::class,
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query->withTrashed()->latest()
            )
            ->columns([
                ImageColumn::make('image')
                    ->label(__('app.input.image'))
                    ->defaultImageUrl(asset(config('app.default.logo')))
                    ->toggleable(),

                TextColumn::make('title')
                    ->label(__('app.input.title'))
                    ->description(fn ($record) => str($record->summary)->limit(50))
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label(__('app.input.status'))
                    ->badge(fn ($record) => $record->status->getLabel())
                    ->icon(fn ($record) => $record->status->getIcon())
                    ->color(fn ($record) => $record->status->getColor())
                    ->toggleable(),

                TextColumn::make('published_at')
                    ->label(__('app.input.published_at'))
                    ->getStateUsing(fn ($record) => $record->published_at?->ago() ?? __('app.status.not_published'))
                    ->description(fn ($record) => $record->published_at?->format('Y-m-d H:i') ?? '')
                    ->toggleable(),

                ImageColumn::make('author.avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->getStateUsing(fn ($record) => $record->author?->getFilamentAvatarUrl() ?? asset(config('app.default.user')))
                    ->toggleable(),

                TextColumn::make('author.name')
                    ->label(__('app.input.author'))
                    ->getStateUsing(fn ($record) => $record->author?->name ?? __('app.status.no_author'))
                    ->description(fn ($record) => $record->author?->email ?? '')
                    ->searchable()
                    ->toggleable(),
            ])
            ->filtersTriggerAction($this->filtersTriggerAction())
            ->filters([
                $this->dateRangeFilter('created_at'),

                SelectFilter::make('status')
                    ->label(__('app.input.status'))
                    ->placeholder(__('app.input.status'))
                    ->options(PostStatus::toSelectArray()),

                $this->trashedFilter(),
            ])->actions([
                $this->tablePublishAction()
                    ->visible(fn ($record) => $record->status !== PostStatus::Published && ! $record->trashed())
                    ->action(fn ($record) => $record->publishNow()),

                $this->tableHideAction()
                    ->visible(fn ($record) => $record->status === PostStatus::Published && ! $record->trashed())
                    ->action(fn ($record) => $record->hideNow()),

                $this->tableDeleteAction()
                    ->hidden(fn ($record) => $record->trashed()),

                $this->tableRestoreAction()
                    ->visible(fn ($record) => $record->trashed()),

                $this->tableForceDeleteAction()
                    ->visible(fn ($record) => $record->trashed()),
            ])
            ->bulkActions([
                $this->tableRestoreBulkAction(),
                $this->tableDeleteBulkAction(),
            ]);
    }
}
