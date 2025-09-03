<?php

namespace App\Filament\Resources\VisitorResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\VisitorResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use App\Filament\Resources\VisitorResource\Widgets\UserInfoWidget;
use App\Filament\Resources\VisitorResource\RelationManagers\VisitorEventsRelationManager;

class ViewUser extends ViewRecord
{
    use InteractsWithRecord;

    protected static string $resource = VisitorResource::class;

    public function getTitle(): string
    {
        return $this->record->name ?? 'No name';
    }

    public function mount(string|int $record): void
    {
        $this->record = $this->resolveRecord($record);

        if (! $this->record->user_id) {
            $this->redirect($this->getResource()::getUrl('view', ['record' => $record]));
        }
    }

    public function getHeaderWidgets(): array
    {
        return [
            UserInfoWidget::make([
                'record' => $this->record,
            ]),
        ];
    }

    public function getHeaderWidgetsColumns(): int|string|array
    {
        return 1;
    }

    public function getRelationManagers(): array
    {
        return [
            VisitorEventsRelationManager::class,
        ];
    }
}
