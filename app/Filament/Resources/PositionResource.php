<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Position;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use App\Filament\Resources\PositionResource\Pages;

class PositionResource extends Resource
{
    protected static ?string $model = Position::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $modelLabel = 'Posizaun';
    protected static ?string $pluralModelLabel = 'Posizaun';
    protected static ?string $navigationGroup = 'Estrutura Igreja';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                ->label('Kodigu')
                ->required()
                ->maxLength(30)
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('name')
                ->label('Naran Posizaun')
                ->required()
                ->maxLength(50),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Nu.')
                    ->sortable()
                    ->searchable(),
                
                 Tables\Columns\TextColumn::make('code')
                    ->label('Kodigu')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Naran Posizaun')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('activeMember.user.username')
                    ->label('Membru Ativu')
                    ->default('-'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPositions::route('/'),
            'create' => Pages\CreatePosition::route('/create'),
            'edit'   => Pages\EditPosition::route('/{record}/edit'),
        ];
    }

     public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
