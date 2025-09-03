<?php

namespace App\Filament\Resources\PromoResource\Pages;

use Filament\Forms\Form;
use App\Filament\Resources\PromoResource;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\PromoResource\Forms\PromoForm;

class CreatePromo extends CreateRecord
{
    protected static string $resource = PromoResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema(PromoForm::getForm());
    }
}
