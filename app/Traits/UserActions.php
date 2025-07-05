<?php

namespace App\Traits;

use Filament\Panel;
use App\Models\User;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\Country;
use Illuminate\Support\Str;
use Random\RandomException;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\Grid;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Password;
// use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;
use Marvinosswald\FilamentInputSelectAffix\TextInputSelectAffix;

trait UserActions
{
    public static function mutateFormDataBeforeCreate(array $data): array
    {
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

        $data['avatar'] = self::setAvatar($data['gender'] ?? null, $role);
        $data['password'] = self::setPassword($data['password'] ?? null);

        return $data;
    }
    public static function mutateEditFormData(array $data, User $user): array
    {
        $data['avatar'] = self::setAvatar($data['gender'], $user->roles->latest());
        return $data;
    }

    public static function uniqueUsername(string $username): bool
    {
        $user = User::where('username', $username)->first(['id']);

        return ! isset($user);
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

    public static function setAvatar($gender = null, $role = null): string
    {
        if ($role instanceof Role) {
            $roleAvatar = Str::slug($role->name) . '.png';
            if (file_exists(public_path("app/avatar/$roleAvatar"))) {
                $avatar = $roleAvatar;
            }
        } elseif ($gender === Gender::Male) {
            $avatar = 'maleUser.png';
        } elseif ($gender === Gender::Female) {
            $avatar = 'femaleUser.png';
        } else {
            $avatar = 'user.png';
        }

        Storage::put(
            path: $path = "app/avatar/$avatar",
            contents: file_get_contents(filename: public_path(path: "app/avatar/$avatar"))
        );

        return $path;
    }

    public static function setPassword(?string $password = null): ?string
    {
        return $password ? bcrypt(value: $password) : null;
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
                        ->disabled(fn() =>  request()->segment(1) === 'admin' ? false : !auth()->user()->isSuper())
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
