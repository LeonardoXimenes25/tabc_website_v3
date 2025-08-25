<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Profile;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProfileResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProfileResource\RelationManagers;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Utilizador';
    protected static ?string $modelLabel      = 'Sarani';
    protected static ?string $pluralModelLabel = 'Sarani';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('author_id')
                    ->label('Sarani')
                    ->relationship('user', 'username')
                    ->preload()
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('full_name')
                    ->label('Naran Kompletu')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->label('Nu. Telemovel')
                    ->tel()
                    ->maxLength(20),

                Forms\Components\Textarea::make('address')
                    ->label('Hela Fatin')
                    ->rows(3),

                Forms\Components\FileUpload::make('photo')
                    ->label('Imajen')
                    ->image()
                    ->directory('profile_photos')
                    ->maxSize(2048)
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Nu. ')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('user.username')->label('username')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('full_name')->label('Naran kompletu')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('Nu. Telemovel')->sortable(),
                Tables\Columns\TextColumn::make('address')->label('Enderesu')->limit(50),
                ImageColumn::make('photo')
                    ->label('Imajen')
                    ->rounded() // ubah jadi rounded jika ada
                    ->size(40),  // atau pakai height dan width
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
