<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Models\Tag;
use Filament\Forms;
use App\Models\Post;
use Filament\Actions;
use Filament\Forms\Form;
use App\Enums\PostStatus;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use App\Filament\Resources\PostResource;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Forms\Components\Actions\Action;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    public function getTitle(): Htmlable|string
    {
        return $this->record->title;
    }

    protected function getHeaderActions(): array
    {
        return [
            Post::deleteAction()
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make()
                    ->columns(12)
                    ->schema([
                        Section::make()
                            ->columnSpan(8)
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('app.input.title'))
                                    ->placeholder(__('app.input.title'))
                                    ->autofocus()
                                    ->required()
                                    ->suffix(fn(Post $record) => $record->slug ? str(view('components.filament.badge', [
                                        'label' => $record->slug,
                                        'color' => 'gray',
                                    ])->render())->toHtmlString() : null)
                                    ->maxLength(50),

                                Textarea::make('summary')
                                    ->label(__('app.input.summary'))
                                    ->placeholder(__('app.input.summary'))
                                    ->required()
                                    ->maxLength(250),

                                RichEditor::make('content')
                                    ->label(__('app.input.content'))
                                    ->placeholder(__('app.input.content'))
                                    ->required(),
                            ]),

                        Section::make()
                            ->columnSpan(4)
                            ->heading(
                                fn(Post $record) => str(view('components.filament.badge', [
                                    'label' => $record->status->getLabel(),
                                    'color' => $record->status->getColor(),
                                    'icon' => $record->status->getIcon(),
                                ])->render())->toHtmlString()
                            )
                            ->headerActions([
                                Action::make('publish')
                                    ->color('success')
                                    ->label(__('app.action.publish_now'))
                                    ->requiresConfirmation()
                                    ->visible(fn(Post $record) => $record->status !== PostStatus::Published)
                                    ->action(fn(Post $record) => $record->publishNow()),

                                Action::make('hide')
                                    ->color('danger')
                                    ->label(__('app.action.hide_now'))
                                    ->requiresConfirmation()
                                    ->visible(fn(Post $record) => $record->status === PostStatus::Published)
                                    ->action(fn(Post $record) => $record->hideNow()),
                            ])
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('posts')
                                    ->label(__('app.input.image'))
                                    ->imageCropAspectRatio('2:1'),

                                Select::make('author_id')
                                    ->native(false)
                                    ->relationship('author', 'name', fn($query) => $query->role('author'))
                                    ->label(__('app.input.author'))
                                    ->placeholder(__('app.input.author')),
                            ]),
                    ]),
            ]);
    }
}
