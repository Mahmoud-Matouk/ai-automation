<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\LeadResource;
use App\Models\Country;
use App\Models\Lead;
use App\Models\User;
use App\Traits\GlobalActions;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Marvinosswald\FilamentInputSelectAffix\TextInputSelectAffix;

class CreateLead extends CreateRecord
{
    use GlobalActions;
    protected static string $resource = LeadResource::class;

    protected function getFormActions(): array
    {
        return [
            $this->getFillAction(Lead::factory()->make()->toArray()),
            ...parent::getFormActions(),
        ];
    }

    public function form($form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->columns([
                        'xs' => 1,
                        'sm' => 2,
                        'lg' => 3,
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
                            ->required(),

                        // Select::make('category_id')
                        //     ->label(__('app.input.category'))
                        //     ->placeholder(__('app.input.category'))
                        //     ->options(Category::pluck('name', 'id'))
                        //     ->required(),

                        // Select::make('service_id')
                        //     ->label(__('app.input.service'))
                        //     ->placeholder(__('app.input.service'))
                        //     ->options(Service::pluck('name', 'id'))
                        //     ->required(),

                        Textarea::make('message')
                            ->label(__('app.input.message'))
                            ->placeholder(__('app.input.message'))
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['agent_id'] = User::role(UserRole::User->value)->first()->id;
        return $data;
    }
}
