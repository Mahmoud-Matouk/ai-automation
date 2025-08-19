<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Models\User;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\Country;
use Filament\Forms\Form;
use App\Traits\GlobalActions;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use App\Filament\Resources\UserResource;
use Filament\Forms\Components\TextInput;
use Illuminate\Validation\Rules\Password;
use Filament\Resources\Pages\CreateRecord;
use Marvinosswald\FilamentInputSelectAffix\TextInputSelectAffix;

class CreateUser extends CreateRecord
{
    use GlobalActions;
    protected static string $resource = UserResource::class;

    protected function getFormActions(): array
    {
        return [
            $this->getFillAction(User::factory()->make()->toArray()),
            ...parent::getFormActions(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->columns([
                        'xs' => 1,
                        'sm' => 2,
                        'xl' => 2,
                    ])
                    ->schema([
                        TextInput::make('name')
                            ->label(__('app.input.name'))
                            ->placeholder(__('app.input.name'))
                            ->autofocus()
                            ->required()
                            ->rules(['regex:/^[\pL\s]+$/u']) // Allows letters and spaces
                            ->maxLength(30),

                        TextInputSelectAffix::make('mobile')
                            ->label(__('app.input.mobile'))
                            ->placeholder(__('app.input.mobile'))
                            ->required()
                            ->numeric()
                            ->maxLength(11)
                            ->minLength(8)
                            ->unique(ignoreRecord: true)
                            ->position('prefix')
                            ->select(fn() => Select::make('country_id')
                                    ->placeholder('Code')
                                    ->position('prefix')
                                    ->required()
                                    ->options(Country::getCountriesDialCodes())),

                        TextInput::make('email')
                            ->label(__('app.input.email'))
                            ->placeholder(__('app.input.email'))
                            ->email()
                            ->rules(['required', 'email:rfc,dns'])
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn($state) => strtolower($state))
                            ->required(),

                        TextInput::make('password')
                            ->label(__('app.input.password'))
                            ->placeholder(__('app.input.password'))
                            ->password()
                            ->revealable()
                            ->required()
                            ->disabled(fn() => !auth()->user()->hasAdminRoles())
                            ->dehydrateStateUsing(function ($state, $record) {
                                return $state !== null ? bcrypt($state) : ($record ? $record->password : null);
                            })
                            ->rules([
                                Password::min(8)
                                    ->mixedCase()
                                    ->letters()
                                    ->numbers(),
                            ]),

                        // FileUpload::make('avatar')
                        //     ->label(__('app.input.avatar'))
                        //     ->avatar()
                        //     ->imageEditor()
                        //     ->rules([
                        //         File::image()
                        //             ->max(10240),
                        //     ])
                        //     ->nullable()
                        //     ->acceptedFileTypes(['image/jpeg', 'image/png'])
                        //     ->maxSize(10240)
                        //     ->helperText(__('app.input.avatar_size', ['size' => '10MB'])),

                        Radio::make('gender')
                            ->label(__('app.input.gender'))
                            ->enum(Gender::class)
                            ->options(Gender::class)
                            ->inline()
                            ->required()
                            ->inlineLabel(false),
                    ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return User::mutateFormDataBeforeCreate($data);
    }

    public function afterCreate(): void
    {
        $this->record->assignRole(UserRole::User->value);
    }
}
