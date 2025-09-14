<?php

namespace App\Filament\Resources;

use App\enums\RolesEnum;
use App\enums\StatusEnum;
use App\Filament\Resources\ArticalResource\Pages;
use App\Filament\Resources\ArticalResource\Pages\ArticalContact;
use App\Filament\Resources\ArticalResource\Pages\EditArtical;
use App\Filament\Resources\ArticalResource\RelationManagers;
use App\Models\Artical;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Str;

class ArticalResource extends Resource
{
    protected static ?string $model = Artical::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                ->live(onBlur:true)
                ->required()
                ->afterStateUpdated(function(string $operation,$state,callable $set){
                    $set('slug' , \Illuminate\Support\Str::slug($state));
                }),
                TextInput::make('slug')->required(),
                TextInput::make('published_by')->required(),
                Select::make('department_id')->relationship('department','name')
                ->label(__('Department'))->preload()->searchable()->required()->reactive(),
                Select::make('status')
            ->options(StatusEnum::labels())
            ->default(StatusEnum::Draft->value)->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                ->label('image')
                ->circular()
                ->size(50),
                TextColumn::make('name')->sortable()->searchable()->words(10),
                TextColumn::make('published_by')->sortable()->searchable(),
                TextColumn::make('status')->badge()->colors(StatusEnum::colors()),
                TextColumn::make('department.name'),

            ])
            ->defaultSort('created_at','desc')
            ->filters([
                SelectFilter::make('status')->options(StatusEnum::labels()),
                SelectFilter::make('department_id')
                ->relationship('department','name')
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
            'index' => Pages\ListArticals::route('/'),
            'create' => Pages\CreateArtical::route('/create'),
            'edit' => Pages\EditArtical::route('/{record}/edit'),
            'contact' => Pages\ArticalContact::route('/{record}/contact'),
        ];
    }
    public static function getRecordSubNavigation(Page $page): array
    {
        return $page ->generateNavigationItems([
            EditArtical::class,
            ArticalContact::class,
        ]);
    }
    public static function canViewAny(): bool
    {
        $user = Filament::auth()->user();
        return $user && $user->hasRole(RolesEnum::Admin->value);
        // Note: ->value if using Backed Enum
    }
}
