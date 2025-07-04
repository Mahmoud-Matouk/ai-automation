<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\Country;
use Filament\Forms\Form;
use Filament\Actions\Action;
use App\Traits\GlobalActions;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Illuminate\Validation\Rules\File;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;
use Marvinosswald\FilamentInputSelectAffix\TextInputSelectAffix;


class CustomRegister extends BaseRegister
{
    use GlobalActions;
    Private array $userData = [];

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('app.input.name'))
                            ->placeholder(__('app.input.name'))
                            ->autofocus()
                            ->required()
                            ->columnSpanFull()
                            ->rules(['regex:/^[\pL\s]+$/u']) // Allows letters and spaces
                            ->maxLength(30),

                        TextInputSelectAffix::make('mobile')
                            ->label(__('app.input.mobile'))
                            ->placeholder(__('app.input.mobile'))
                            ->required()
                            ->numeric()
                            ->maxLength(11)
                            ->minLength(8)
                            ->unique($this->getUserModel())
                            ->columnSpanFull()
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
                            ->unique($this->getUserModel())
                            ->columnSpanFull()
                            ->dehydrateStateUsing(fn($state) => strtolower($state))
                            ->required(),

                        TextInput::make('password')
                            ->label(__('app.input.password'))
                            ->placeholder(__('app.input.password'))
                            ->password()
                            ->revealable()
                            ->columnSpanFull()
                            ->required()
                            ->rules([
                                Password::min(8)
                                    ->mixedCase()
                                    ->letters()
                                    ->numbers(),
                            ]),

                        // FileUpload::make('avatar')
                        //     ->label(__('app.input.avatar'))
                        //     ->avatar()
                        //     ->required()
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

    protected function getFormActions(): array
    {
        return [
            $this->getRegisterFormAction(),
            $this->getFillAction(User::factory()->make()->toArray()),
        ];
    }

    public function getRegisterFormAction(): Action
    {
        return Action::make('authenticate')
            ->label(__('app.action.register'))
            ->submit('authenticate');
    }

    protected function mutateFormDataBeforeRegister(array $data): array
    {
        $this->userData = $data;
        return User::mutateFormDataBeforeCreate($data);
    }

    public function afterRegister(): void
    {
        $data = $this->userData;
        $user = User::where('email', $data['email'])->first();
        $user->assignRole(UserRole::User);
    }
}
