<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\WorshipRole;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use App\Filament\Resources\WorshipRoleResource\Pages;

class WorshipRoleResource extends Resource
{
    protected static ?string $model = WorshipRole::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack'; // icon bisa diganti
    protected static ?string $navigationLabel = 'Kargu';
    protected static ?string $modelLabel = 'Kargu';
    protected static ?string $pluralModelLabel = 'Kargu';
    protected static ?string $navigationGroup = 'Utilizador';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Kodigu')
                    ->required()
                    ->maxLength(8)
                    ->unique(ignoreRecord: true),

                Forms\Components\TextInput::make('name')
                    ->label('Kargu')
                    ->required()
                    ->maxLength(30)
                    ->unique(ignoreRecord: true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable()->searchable()->label('Nu. '),
                Tables\Columns\TextColumn::make('code')->sortable()->searchable()->label('Kodigu'),
                Tables\Columns\TextColumn::make('name')->sortable()->searchable()->label('Numeru'),
                Tables\Columns\TextColumn::make('users_count')
                    ->label('Utilizador Konta')
                    ->counts('users')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edita'),
                Tables\Actions\DeleteAction::make()->label('Apaga'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Bisa nanti ditambah relasi ke users jika mau
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorshipRoles::route('/'),
            'create' => Pages\CreateWorshipRole::route('/create'),
            'edit' => Pages\EditWorshipRole::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
