<?php

namespace App\Filament\Resources\PromoResource\Forms;

use Illuminate\Support\Str;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;

class PromoForm
{
    public static function getForm(): array
    {
        return [
            Section::make()
                ->columns([
                    'xs' => 1,
                    'sm' => 2,
                    'xl' => 2,
                ])
                ->schema([
                    TextInput::make('name')
                        ->label(__('app.input.name'))
                        ->required()
                        ->maxLength(50)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, $set, $get) {
                            if (! $get('code')) {
                                $set('code', Str::slug($state));
                            }
                        }),

                    TextInput::make('code')
                        ->label(__('app.input.code'))
                        ->required()
                        ->maxLength(50)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),
                ]),
        ];
    }
}
