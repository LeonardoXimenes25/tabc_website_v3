<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Models\CategorySong;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use App\Filament\Resources\CategorySongResource\Pages;

class CategorySongResource extends Resource
{
    protected static ?string $model = CategorySong::class;

    public static function getNavigationGroup(): ?string
    {
        return 'Letra Musika';
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel = 'Kategoria';
    protected static ?string $pluralModelLabel = 'Kategoria';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Kodigu')
                    ->required()
                    ->maxLength(10)
                    ->unique(ignoreRecord: true)
                    ->default(fn () => self::generateNextCode()),

                Forms\Components\TextInput::make('name')
                    ->label('Naran Kategoria')
                    ->required()
                    ->maxLength(255),

                // slug tetap auto-generate di model, tidak tampil di form
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Nu.')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('code')->label('Kodigu')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('name')->label('Naran Kategoria')->sortable()->searchable(),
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
            'index' => Pages\ListCategorySongs::route('/'),
            'create' => Pages\CreateCategorySong::route('/create'),
            'edit' => Pages\EditCategorySong::route('/{record}/edit'),
        ];
    }

    // Fungsi untuk generate kode berikutnya dengan format ART001, ART002, dst
    public static function generateNextCode(): string
    {
        $latestCode = CategorySong::query()
            ->orderByDesc('code')
            ->value('code');

        if ($latestCode) {
            $number = (int) substr($latestCode, 3);
            $number++;
        } else {
            $number = 1;
        }

        return 'MUS' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
