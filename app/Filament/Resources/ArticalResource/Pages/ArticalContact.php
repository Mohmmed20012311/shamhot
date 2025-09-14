<?php

namespace App\Filament\Resources\ArticalResource\Pages;

use App\Filament\Resources\ArticalResource;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

use function Laravel\Prompts\textarea;

class ArticalContact extends EditRecord
{
    protected static string $resource = ArticalResource::class;
    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';
    protected static ?string $title = 'variation';

    public function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        return $form
            ->schema([
                Repeater::make('ArticalHeader')->relationship()->collapsible()->defaultItems(1)->addActionLabel('Add New hearder')
                    ->columns(2)->columnSpan(2)->schema([
                        TextInput::make('name')->required(),
                        Repeater::make('Decsription')->relationship()->collapsible()->schema([
                            RichEditor::make('descriptions')
                                ->required()
                                ->toolbarButtons([
                                    'blockquote',
                                    'bold',
                                    'bulletList',
                                    'h2',
                                    'h3',
                                    'italic',
                                    'link',
                                    'orderedList',
                                    'redo',
                                    'strike',
                                    'underline',
                                    'undo',
                                    'table,'
                                ])->columnSpan(2),
                                FileUpload::make('image')
                                ->label('Artical image')
                                ->image()
                                ->directory('image/artical') // storage/app/public/posts/images
                                ->required()
                                ->maxSize(2048) // 200MB
                                ->imageResizeTargetWidth(800)
                                ->imageResizeTargetHeight(500)
                                ->nullable()
                                ->columnSpanFull(),
                        ])
                    ])
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
