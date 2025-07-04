<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Models\Post;
use Filament\Forms\Form;
use Filament\Actions\Action;
use App\Traits\GlobalActions;
use Filament\Forms\Components\Section;
use App\Filament\Resources\PostResource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use GlobalActions;
    protected static string $resource = PostResource::class;

    public function getTitle(): string
    {
        return __('app.action.create');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getFillAction(Post::factory()->make()->toArray()),
            ...parent::getFormActions(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->columns()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('app.input.title'))
                            ->placeholder(__('app.input.title'))
                            ->autofocus()
                            ->required()
                            ->maxLength(50),

                        TextInput::make('summary')
                            ->label(__('app.input.summary'))
                            ->placeholder(__('app.input.summary'))
                            ->required()
                            ->maxLength(250),
                    ]),

                Section::make()
                    ->columns(1)
                    ->schema([
                        RichEditor::make('content')
                            ->label(__('app.input.content'))
                            ->placeholder(__('app.input.content'))
                            ->required(),
                    ]),

                Section::make()
                    ->columns(1)
                    ->schema([
                        FileUpload::make('image')
                            ->label(__('app.input.image'))
                            ->image()
                            ->required(),
                    ]),
            ]);
    }
}
