<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\FellowshipType;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\FellowshipTypeResource\Pages;
use App\Filament\Resources\FellowshipTypeResource\RelationManagers;

class FellowshipTypeResource extends Resource
{
    protected static ?string $model = FellowshipType::class;

    public static function getNavigationGroup(): ?string
    {
        return 'Orariu Misa';
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel = 'Tipu Kultu';
    protected static ?string $pluralModelLabel = 'Tipu Kultu';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('code')
                    ->label('Kódigu')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),

                TextInput::make('name')
                    ->label('Tipu Kultu')
                    ->required()
                    ->maxLength(255),

                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Nu.')->sortable()->searchable(),
                TextColumn::make('code')->label('Kodigu')->sortable()->searchable(),
                TextColumn::make('name')->label('Tipu Kultu')->sortable()->searchable(),
                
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
            'index' => Pages\ListFellowshipTypes::route('/'),
            'create' => Pages\CreateFellowshipType::route('/create'),
            'edit' => Pages\EditFellowshipType::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
