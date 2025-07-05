<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Models\User;
use App\Enums\UserRole;
use App\Models\RoleModel;
use Filament\Actions\EditAction;
use Filament\Infolists\Infolist;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\Grid;
use Illuminate\Support\Facades\Storage;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): Htmlable|string
    {
        return $this->record->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            User::editAction()
                ->modalWidth('xl')
                ->hidden(fn(User $record) => $record->isSuper())
                ->form(User::getEditUserForm()),
        ];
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
                            ->defaultImageUrl(url(config('app.fallback.anonymous')))
                            ->getStateUsing(fn($record) => asset($record->avatar))
                            ->size(66),

                        TextEntry::make('name')
                            ->hiddenLabel()
                            ->color('primary')
                            ->icon('iconsax-bro-user')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->helperText(fn($record) => $record->email)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),

                        TextEntry::make('mobile')
                            ->hiddenLabel()
                            ->color('primary')
                            ->icon('iconsax-bro-mobile')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->getStateUsing(fn($record) => '+' . $record->country->dial_code . ' ' . $record->mobile)
                            ->helperText(fn($record) => $record->country->name)
                            ->copyable()
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),

                        // TextEntry::make('locale')
                        //     ->hiddenLabel()
                        //     ->color('primary')
                        //     ->icon('iconsax-bro-global')
                        //     ->getStateUsing(
                        //         fn (User $record) => $record->locale
                        //     )
                        //     ->helperText(
                        //         fn (User $record) => $record->getLocaleLabel()
                        //     )
                        //     ->size(TextEntry\TextEntrySize::Large)
                        //     ->extraAttributes([
                        //         'class' => 'font-bold',
                        //     ]),
                    ]),

                Grid::make()->schema([
                    Section::make()
                        ->columnSpan(1)
                        ->extraAttributes([
                            'class' => 'h-full',
                        ])
                        ->schema([
                            RepeatableEntry::make('roles')
                                ->label(__('app.input.role'))
                                ->grid()
                                ->hintAction(
                                    Action::make('addRole')
                                        ->icon('iconsax-bro-add-circle')
                                        ->label(__('app.action.add_role'))
                                        ->modalWidth('md')
                                        ->hidden(fn(User $record) => !auth()->user()->hasAdminRoles() || ($record->isSuper() && !auth()->user()->isSuper()))
                                        ->modalSubmitActionLabel(__('app.action.save'))
                                        ->form(
                                            fn(User $record) => [
                                                Select::make('roles')
                                                    ->hiddenLabel()
                                                    ->multiple()
                                                    ->native(false)
                                                    ->options(RoleModel::all()->mapWithKeys(fn(RoleModel $role) => [$role->name => UserRole::from($role->name)->getLabel()]))
                                                    ->disableOptionWhen(fn($value) => $record->hasRole($value) || ($value === UserRole::SuperAdmin->value && !auth()->user()->hasRole(UserRole::SuperAdmin->value))),
                                            ]
                                        )
                                        ->action(fn(User $record, array $data) => $record->assignRole($data['roles']))
                                )
                                ->schema([
                                    TextEntry::make('name')
                                        ->hiddenLabel()
                                        ->color('primary')
                                        ->formatStateUsing(fn($state) => UserRole::from($state)->getLabel())
                                        ->helperText(fn($state) => UserRole::from($state)->getDescription())
                                        ->suffixAction(
                                            Action::make('toggleRole')
                                                ->color('danger')
                                                ->iconButton()
                                                ->icon('iconsax-bro-close-circle')
                                                ->requiresConfirmation()
                                                ->hidden(fn() => !auth()->user()->hasAdminRoles() || ($this->record->isSuper() && !auth()->user()->isSuper()))
                                                ->action(fn (Role $record, User $user) => $user->removeRole($record))
                                        )
                                        ->size(TextEntrySize::Large)
                                        ->extraAttributes([
                                            'class' => 'font-bold',
                                        ]),
                                ]),
                        ]),
                ]),
            ]);
    }

    public function getRelationManagers(): array
    {
        return [
            //
        ];
    }
}
