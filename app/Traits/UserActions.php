<?php

namespace App\Traits;

use App\Models\User;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\Country;
use App\Models\RoleModel;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Validation\Rules\Password;
use Marvinosswald\FilamentInputSelectAffix\TextInputSelectAffix;

trait UserActions
{
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        // dd($data);
        if (isset($data['country_code'])) {
            $country = Country::firstWhere('iso2', $data['country_code']);
            $data['country_id'] = $country?->id;
            unset($data['country_code']);
        }

        $data['name'] = str($data['name'])->title()->toString();

        if (isset($data['email']) && $data['email'] !== '') {
            $data['email'] = str($data['email'])->lower()->toString();
        } else {
            $data['email'] = null;
        }

        $data['gender'] = Gender::from($data['gender']);
        $data['username'] = self::setUsername($data['name']);
        $role = null;
        if (isset($data['roles']) && is_array($data['roles']) && !empty($data['roles'])) {
            $roleName = $data['roles'][0];
            $role = Role::where('name', $roleName)->first();
        }

        $data['avatar'] = self::setAvatar($data['gender'] ?? null, $role ?? null);
        // $data['password'] = self::setPassword($data['password'] ?? null);

        return $data;
    }
    public static function mutateEditFormData(array $data, User $user): array
    {
        $data['gender'] = Gender::from($data['gender']);
        $role = $user->roles->first()->name ?? null;
        $data['avatar'] = self::setAvatar($data['gender'], $role);
        return $data;
    }

    public static function uniqueUsername(string $username): bool
    {
        $user = User::where('username', $username)->first(['id']);
        return !isset($user);
    }

    public static function setUsername(string $name): string
    {
        $username = Str::slug($name);

        if (self::uniqueUsername($username)) {
            return $username;
        }

        for ($i = 1; $i <= 1000000; $i++) {
            $try = $username . '-' . $i;

            if (self::uniqueUsername($try)) {
                $username = $try;
                break;
            }
        }

        return $username;
    }

    public static function setAvatar($gender = null, $roleName = null): string
    {
        $avatar = 'user.png';

        if ($roleName === UserRole::User->value || !$roleName) {
            $avatar = match ($gender->value) {
                Gender::Male->value => 'maleUser.png',
                Gender::Female->value => 'femaleUser.png',
                default => 'user.png',
            };
        } else {
            $roleAvatar = Str::slug($roleName) . '.png';
            if (file_exists(public_path("app/avatar/$roleAvatar"))) {
                $avatar = $roleAvatar;
            }
        }
        // dd($avatar);

        $path = "app/avatar/$avatar";

        return $path;
    }

    public static function setPassword(?string $password = null): ?string
    {
        return $password ? bcrypt(value : $password): null;
    }

    public static function getRolesForForm()
    {
        return RoleModel::whereNotIn('name', [])
            ->orderBy('id', 'asc')
            ->get()
            ->mapWithKeys(fn(RoleModel $role) => [$role->name => UserRole::from($role->name)->getLabel()]);
    }

    public static function getEditUserForm(): array
    {
        return [
            Grid::make()
                ->columns(1)
                ->schema([
                    TextInput::make('name')
                        ->label(__('app.input.name'))
                        ->placeholder(__('app.input.name'))
                        ->autofocus()
                        ->required()
                        ->suffix(fn(User $record) => $record->username ? str(view('components.filament.badge', [
                            'label' => Str::limit($record->username, 10),
                            'color' => 'gray',
                        ])->render())->toHtmlString() : null)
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
                        ->disabled(fn() => request()->segment(1) === 'admin' ? false : !auth()->user()->isSuper())
                        ->dehydrateStateUsing(function ($state, $record) {
                            return $state !== null ? bcrypt($state) : ($record ? $record->password : null);
                        })
                        ->rules([
                            Password::min(8)
                                ->mixedCase()
                                ->letters()
                                ->numbers(),
                            'regex:/^[a-zA-Z0-9]*$/',
                        ]),

                    // FileUpload::make('avatar')
                    //     ->label(__('app.input.avatar'))
                    //     ->avatar()
                    //     ->imageEditor()
                    //     ->rules([
                    //         File::image()
                    //             ->max(1024 * 1024 * 10),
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
        ];
    }
}
