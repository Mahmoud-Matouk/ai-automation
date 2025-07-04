<?php

namespace App\Traits;

use App\Models\Lead;
use App\Enums\UserRole;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;

trait GlobalActions
{
    protected function getFillAction(array $data = []): Action
    {
        return Action::make('fill')
            ->label(__('app.action.fill'))
            ->icon('iconoir-magic-wand')
            ->outlined()
            ->action(function ($livewire) use ($data) {
                $livewire->form->fill($data);
            })
            ->hidden(app()->environment('production'));
    }

    protected function createAction(): CreateAction
    {
        return CreateAction::make()
            ->label(__('app.action.create'))
            ->icon('iconsax-bro-add')
            ->outlined();
    }

    protected function editAction(): EditAction
    {
        return EditAction::make('edit')
            ->label(__('app.action.edit'))
            ->icon('iconoir-page-edit')
            ->outlined();
    }

    protected function deleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->label(__('app.action.delete'))
            ->icon('iconsax-bro-trash')
            ->outlined();
    }

    public function scopeActive(Builder $builder, $active = true): Builder
    {
        return $builder->where(column: 'active', value: $active);
    }
}
