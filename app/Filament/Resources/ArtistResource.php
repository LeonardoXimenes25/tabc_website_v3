<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Artist;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;

use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ArtistResource\Pages;

class ArtistResource extends Resource
{
    protected static ?string $model = Artist::class;

    /** Tempatkan di grup menu yang sama dengan Song */
    public static function getNavigationGroup(): ?string
    {
        return 'Letra Musika';
    }

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $modelLabel      = 'Artista';
    protected static ?string $pluralModelLabel = 'Artistas';

    /* ---------- FORM ---------- */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')
                    ->label('Kodigu')
                    ->required()
                    ->maxLength(10)
                    ->unique(ignoreRecord: true)
                    ->helperText('Kodigu automatika maibe bele mos edit manual.')
                    ->default(fn () => self::generateNextCode()),

            Forms\Components\TextInput::make('name')
                    ->label('Naran Artista')
                    ->required()
                    ->maxLength(255),
        ]);
    }

    /* ---------- TABLE ---------- */
    public static function table(Table $table): Table
    {
        return $table
            ->query(Artist::withCount('songs'))  // supaya ada kolom songs_count
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Nu.')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('code')->label('Kodigu')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('name')->label('Naran Kategoria')->sortable()->searchable(),
            ])
            ->filters([
                /* contoh filter by jumlah lagu */
                Tables\Filters\Filter::make('has_songs')
                    ->label('Iha Lagu')
                    ->query(fn (Builder $query): Builder => $query->has('songs')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    /* ---------- PAGES ---------- */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListArtists::route('/'),
            'create' => Pages\CreateArtist::route('/create'),
            'edit'   => Pages\EditArtist::route('/{record}/edit'),
        ];
    }

    /* ---------- RELATIONS ---------- */
    public static function getRelations(): array
    {
        // Jika ingin kelola lagu via relation‑manager tambahkan di sini
        return [];
    }

     public static function generateNextCode(): string
    {
        $latestCode = Artist::query()
            ->orderByDesc('code')
            ->value('code');

        if ($latestCode) {
            $number = (int) substr($latestCode, 3);
            $number++;
        } else {
            $number = 1;
        }

        return 'KAN' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
