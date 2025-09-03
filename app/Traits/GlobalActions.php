<?php

namespace App\Traits;

use Closure;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Route;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\RestoreBulkAction;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Actions\EditAction as HeaderEditAction;
use STS\FilamentImpersonate\Tables\Actions\Impersonate;
use Filament\Actions\CreateAction as HeaderCreateAction;
use Filament\Actions\DeleteAction as HeaderDeleteAction;
use Filament\Forms\Components\Actions\Action as FormAction;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

trait GlobalActions
{
    // ! fill action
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

    // ! header actions
    protected function createAction(): HeaderCreateAction
    {
        return HeaderCreateAction::make()
            ->label(__('app.action.create'))
            ->icon('iconsax-bro-add')
            ->outlined();
    }

    protected function editAction(): HeaderEditAction
    {
        return HeaderEditAction::make('edit')
            ->label(__('app.action.edit'))
            ->icon('iconsax-bro-edit')
            ->outlined();
    }

    protected function deleteAction(): HeaderDeleteAction
    {
        return HeaderDeleteAction::make()
            ->label(__('app.action.delete'))
            ->icon('iconsax-bro-trash')
            ->outlined();
    }

    // ! filters
    protected function filtersTriggerAction(): Closure
    {
        return fn ($action) => $action
            ->button()
            ->label(__('app.action.filter'));
    }

    protected function dateRangeFilter(string $column): DateRangeFilter
    {
        return DateRangeFilter::make($column)
            ->label(__('app.action.date_range'))
            ->withIndicator()
            ->placeholder(__('app.action.date_range'))
            ->useRangeLabels();
    }

    protected function trashedFilter(): TrashedFilter
    {
        return TrashedFilter::make()
            ->native(false);
    }

    // ! table columns
    protected function tableDateColumn(string $column): TextColumn
    {
        return TextColumn::make($column)
            ->label(__("app.input.$column"))
            ->description(fn ($record) => $record->{$column}->format('h:i:s A'))
            ->dateTime('d F Y')
            ->icon('heroicon-o-calendar')
            ->sortable()
            ->toggleable();
    }

    // ! form actions

    protected function formPublishAction()
    {
        return FormAction::make('publish')
            ->label(__('app.action.publish_now'))
            ->icon('iconsax-bro-wifi')
            ->color('success')
            ->outlined()
            ->requiresConfirmation();
    }

    protected function formHideAction()
    {
        return FormAction::make('hide')
            ->label(__('app.action.hide_now'))
            ->icon('iconsax-bro-eye-slash')
            ->color('danger')
            ->outlined()
            ->requiresConfirmation();
    }

    // ! table actions
    protected function tableDeleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->icon('iconsax-bro-trash')
            ->iconButton()
            ->outlined()
            ->tooltip(__('app.action.delete'));
    }

    protected function tableRestoreAction(): RestoreAction
    {
        return RestoreAction::make();
    }

    protected function tableForceDeleteAction(): ForceDeleteAction
    {
        return ForceDeleteAction::make()
            ->icon('iconsax-bro-trash');
    }

    protected function tableEditAction(): EditAction
    {
        return EditAction::make()
            ->iconButton()
            ->icon('iconsax-bro-edit')
            ->tooltip(__('app.action.edit'));
    }

    protected function tableViewAction(): ViewAction
    {
        return ViewAction::make()
            ->iconButton()
            ->icon('iconsax-bro-eye')
            ->color('primary')
            ->tooltip(__('app.action.view'));
    }

    protected function tableImpersonateAction(): Impersonate
    {
        $currentRoute = Route::currentRouteName();
        $redirectRoute = str_starts_with($currentRoute, 'livewire.')
            ? route('filament.admin.resources.users.index')
            : route($currentRoute);

        return Impersonate::make()
            ->tooltip(__('app.action.impersonate'))
            ->icon('iconsax-bro-profile-circle')
            ->hidden(fn ($record) => $record->isFirstUser() || ($record->isSuper() && ! auth()->user()->isSuper()))
            ->redirectTo($redirectRoute);
    }

    protected function tableCopyAction()
    {
        return TableAction::make('copy')
            ->iconButton()
            ->icon('iconsax-bro-copy')
            ->tooltip(fn ($record) => $record->getLink())
            ->action(function ($livewire, $record) {
                $livewire->js(
                    'window.navigator.clipboard.writeText("'.$record->getLink().'");'
                );
            });
    }

    protected function tablePublishAction()
    {
        return TableAction::make('publish')
            ->tooltip(__('app.action.publish_now'))
            ->iconButton()
            ->color('success')
            ->requiresConfirmation()
            ->icon('iconsax-bro-wifi');
    }

    protected function tableHideAction()
    {
        return TableAction::make('hide')
            ->tooltip(__('app.action.hide_now'))
            ->iconButton()
            ->color('danger')
            ->requiresConfirmation()
            ->icon('iconsax-bro-eye-slash');
    }

    // ! table bulk actions
    protected function tableRestoreBulkAction(): RestoreBulkAction
    {
        return RestoreBulkAction::make()
            ->outlined();
    }

    protected function tableDeleteBulkAction(): DeleteBulkAction
    {
        return DeleteBulkAction::make()
            ->color('danger')
            ->outlined()
            ->icon('iconsax-bro-trash');
    }

    // ! scope
    public function scopeActive(Builder $builder, $active = true): Builder
    {
        return $builder->where(column: 'active', value: $active);
    }
}
