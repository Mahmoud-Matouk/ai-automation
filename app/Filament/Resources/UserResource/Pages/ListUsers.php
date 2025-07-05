<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Models\User;
use App\Enums\UserRole;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\UserResource;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Actions\DeleteBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\RestoreBulkAction;
use Archilex\ToggleIconColumn\Columns\ToggleIconColumn;
use STS\FilamentImpersonate\Tables\Actions\Impersonate;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            User::createAction(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query) => $query->withTrashed()->sortByRole()
            )
            ->columns([
                ImageColumn::make('avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->size(36)
                    ->grow(false)
                    ->getStateUsing(fn($record) => $record->avatar ? asset($record->avatar) : url(config('app.fallback.anonymous'))),

                TextColumn::make('name')
                    ->label(__('app.input.name'))
                    ->limit(30)
                    ->description(fn(User $record) => $record->username)
                    ->searchable(['name', 'username']),

                TextColumn::make('email')
                    ->label(__('app.input.email'))
                    ->limit(22)
                    ->description(fn(User $record) => $record->locale_mobile)
                    ->searchable(['email', 'locale_mobile', 'mobile']),

                TextColumn::make('roles')
                    ->badge()
                    ->state(fn(User $record) => $record->roles->map(fn(Role $role) => UserRole::from($role->name)?->getLabel())->toArray())
                    ->limitList(1)
                    ->separator(),

                ToggleIconColumn::make('active')
                    ->label(__('app.input.active'))
                    ->onIcon('iconsax-bro-verify')
                    ->offIcon('iconsax-bro-close-circle')
                    ->onColor('success')
                    ->offColor('secondary')
                    ->hoverColor('primary')
                    ->disabled(fn(User $record) => $record->isSuper())
                    ->alignCenter(),
            ])
            ->filtersTriggerAction(
                fn($action) => $action
                    ->button()
                    ->label('Filter'),
            )
            ->filters([
                DateRangeFilter::make('created_at')
                    ->label(__('app.action.date_range'))
                    ->withIndicator()
                    ->placeholder(__('app.action.date_range'))
                    ->useRangeLabels(),

                SelectFilter::make('roles')
                    ->multiple()
                    ->preload()
                    ->label(__('app.action.role'))
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn(Role $role) => UserRole::from($role->name)->getLabel()),

                TrashedFilter::make()->native(false),
            ])
            ->actions([
                EditAction::make()
                    ->modalWidth('lg')
                    ->iconButton()
                    ->icon('iconoir-page-edit')
                    ->tooltip(__('app.action.edit'))
                    ->form(User::getEditUserForm())
                    ->mutateFormDataUsing(fn(array $data, User $user) => User::mutateEditFormData($data, $user))
                    ->hidden(fn(User $record) => $record->isSuper()),

                DeleteAction::make()
                    ->iconButton()
                    ->icon('iconoir-trash')
                    ->hidden(fn(User $record) => $record->isSuper() || ! auth()->user()->hasAdminRoles() || $record->trashed())
                    ->tooltip(__('app.action.delete')),

                RestoreAction::make()
                    ->visible(fn(User $record) => auth()->user()->hasAdminRoles() && $record->trashed()),

                ForceDeleteAction::make()
                    ->visible(fn(User $record) => auth()->user()->isSuper() && $record->trashed()),
            ])
            ->bulkActions([
                RestoreBulkAction::make()
                    ->visible(fn(User $record) => auth()->user()->isSuper() && ! $record->trashed()),

                DeleteBulkAction::make()
                    ->visible(fn(User $record) => auth()->user()->isSuper() && ! $record->trashed()),
            ]);
    }
}
