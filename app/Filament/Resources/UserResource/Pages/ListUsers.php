<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Models\User;
use App\Enums\UserRole;
use Filament\Tables\Table;
use App\Traits\GlobalActions;
use Spatie\Permission\Models\Role;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\UserResource;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Archilex\ToggleIconColumn\Columns\ToggleIconColumn;

class ListUsers extends ListRecords
{
    use GlobalActions;

    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->createAction(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query->withTrashed()->sortByRole()
            )
            ->columns([
                ImageColumn::make('avatar')
                    ->label(__('app.input.avatar'))
                    ->circular()
                    ->size(36)
                    ->grow(false)
                    ->getStateUsing(fn ($record) => $record->avatar ? asset($record->avatar) : url(config('app.default.user'))),

                TextColumn::make('name')
                    ->label(__('app.input.name'))
                    ->limit(30)
                    ->description(fn (User $record) => $record->username)
                    ->searchable(['name', 'username']),

                TextColumn::make('email')
                    ->label(__('app.input.email'))
                    ->limit(22)
                    ->description(fn (User $record) => $record->locale_mobile)
                    ->searchable(['email', 'locale_mobile', 'mobile']),

                TextColumn::make('roles')
                    ->badge()
                    ->state(fn (User $record) => $record->roles->map(fn (Role $role) => UserRole::from($role->name)?->getLabel())->toArray())
                    ->color(fn (User $record) => $record->roles->map(fn (Role $role) => UserRole::from($role->name)?->getColor())->first())
                    ->limitList(1)
                    ->separator(),

                ToggleIconColumn::make('active')
                    ->label(__('app.input.active'))
                    ->onIcon('iconsax-bro-verify')
                    ->offIcon('iconsax-bro-close-circle')
                    ->onColor('primary')
                    ->offColor('secondary')
                    ->hoverColor('success')
                    ->tooltip(fn ($record) => $record->active ? __('app.action.deactivate') : __('app.action.activate'))
                    ->disabled(fn ($record) => $record->isFirstUser() || ($record->isSuper() && ! auth()->user()->isSuper()))
                    ->alignCenter(),
            ])
            ->filtersTriggerAction($this->filtersTriggerAction())
            ->filters([
                $this->dateRangeFilter('users.created_at'),

                SelectFilter::make('roles')
                    ->multiple()
                    ->preload()
                    ->label(__('app.action.role'))
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Role $role) => UserRole::from($role->name)->getLabel()),

                $this->trashedFilter(),
            ])
            ->actions([
                $this->tableImpersonateAction(),

                $this->tableEditAction()
                    ->modalWidth('lg')
                    ->form(User::getEditUserForm())
                    ->mutateFormDataUsing(fn (array $data, User $user) => User::mutateEditFormData($data, $user))
                    ->hidden(fn (User $record) => ($record->isFirstUser() && ! auth()->user()->isFirstUser()) || ($record->isSuper() && ! auth()->user()->isSuper()) || $record->trashed()),

                $this->tableDeleteAction()
                    ->hidden(fn (User $record) => $record->isFirstUser() || ($record->isSuper() && ! auth()->user()->isSuper()) || $record->trashed()),

                $this->tableRestoreAction()
                    ->visible(fn (User $record) => $record->trashed()),

                $this->tableForceDeleteAction()
                    ->visible(fn (User $record) => $record->trashed()),
            ])
            ->bulkActions([
                $this->tableRestoreBulkAction(),
                $this->tableDeleteBulkAction()
                    ->action(function (Collection $records) {
                        $records->filter(fn (User $record) => ! $record->isSuper())->each->delete();
                    }),
            ]);
    }
}
