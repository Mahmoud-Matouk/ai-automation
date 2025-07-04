<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Models\Lead;
use App\Models\User;
use App\Enums\LeadStatus;
use Filament\Actions\EditAction;
use Filament\Infolists\Infolist;
use Filament\Actions\LocaleSwitcher;
use Filament\Infolists\Components\Grid;
use App\Filament\Resources\LeadResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use Filament\Resources\Pages\ViewRecord\Concerns\Translatable;
use App\Filament\Resources\LeadResource\RelationManagers\ActionsRelationManager;

class ViewLead extends ViewRecord
{
    // use Translatable;
    protected static string $resource = LeadResource::class;

    public function getTitle(): Htmlable|string
    {
        return $this->record->name;
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if(auth()->user()?->isAgent()) {
            if(! $this->record->agent_id) {
                $this->record->update([
                    'agent_id' => auth()->id(),
                    'status' => LeadStatus::Follow,
                    'followed_at' => now(),
                    // 'deadline_at' => now()->addDays(7)
                ]);

                $this->record->actions()->create([
                    'from_status' => LeadStatus::New,
                    'to_status' => LeadStatus::Follow,
                    'agent_id' => auth()->id(),
                    'comment' => 'تم الإستحواذ على العميل',
                ]);
            }
        }
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make()
                    ->columns([
                        'default' => 2,
                        'md' => 3,
                    ])
                    ->schema([
                        TextEntry::make('name')
                            ->hiddenLabel()
                            ->color('primary')
                            ->icon('iconsax-bro-user')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->helperText(fn (Lead $record) => $record->email)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),

                        TextEntry::make('mobile')
                            ->hiddenLabel()
                            ->copyable()
                            ->color('primary')
                            ->icon('iconsax-bro-mobile')
                            ->size(TextEntry\TextEntrySize::Large)
                            ->getStateUsing(fn($record) => '+' . $record->country->dial_code . ' ' . $record->mobile)
                            ->helperText(fn($record) => $record->country->name)
                            ->extraAttributes([
                                'class' => 'font-bold',
                            ]),
                    ]),

                    Grid::make()->schema([
                        Section::make()
                            ->columns(1)
                            ->extraAttributes([
                                'class' => 'h-full',
                            ])
                            ->schema([
                                TextEntry::make('message')
                                    ->hiddenLabel()
                                    ->color('primary')
                                    ->icon('iconsax-bro-message')
                                    ->size(TextEntry\TextEntrySize::Large)
                                    ->state(fn (Lead $record) => $record->message ?? '--')
                                    ->extraAttributes([
                                        'class' => 'font-bold',
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public function getRelationManagers(): array
    {
        return [
            ActionsRelationManager::class
        ];
    }
}
