<?php

namespace App\Filament\Resources\SongResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;

class SongLyricsRelationManager extends RelationManager
{
    protected static string $relationship = 'lyrics';
    protected static ?string $title = 'Letra Lagu';

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('verse_number')
                ->label('Nomor Verse')
                ->required()
                ->numeric()
                ->minValue(1),

            Textarea::make('content')
                ->label('Isi Lirik')
                ->required()
                ->rows(3),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('verse_number')
                    ->label('Verse')
                    ->sortable(),

                TextColumn::make('content')
                    ->label('Isi')
                    ->limit(50)
                    ->wrap(),
            ])
            ->defaultSort('verse_number')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
