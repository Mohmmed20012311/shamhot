<?php

namespace App\Filament\Resources;

use App\enums\RolesEnum;
use App\Filament\Resources\ExperimentResource\Pages;
use App\Filament\Resources\ExperimentResource\RelationManagers;
use App\Models\Experiment;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class ExperimentResource extends Resource
{
    protected static ?string $model = Experiment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')->nullable(),
                TextInput::make('from_num')->integer()->required(),
                TextInput::make('to_num')->integer()->required(),
                FileUpload::make('image')
                    ->label('image')
                    ->image()
                    ->directory('image/experiments') // storage/app/public/posts/images
                    ->required()
                    ->maxSize(2048) // 200MB
                    ->imageResizeTargetWidth(800)
                    ->imageResizeTargetHeight(500)
                    ->nullable()
                    ->columnSpanFull(),
                Checkbox::make('active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('image')
                    ->circular()
                    ->size(50),
                TextColumn::make('title')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('from_num')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('to_num')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperiments::route('/'),
            'create' => Pages\CreateExperiment::route('/create'),
            'edit' => Pages\EditExperiment::route('/{record}/edit'),
        ];
    }
    public static function canViewAny(): bool
    {
        $user = Filament::auth()->user();
        return $user && $user->hasRole(RolesEnum::Admin->value);
        // Note: ->value if using Backed Enum
    }
}
