<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\SongComment;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SongCommentResource\Pages;
use App\Filament\Resources\SongCommentResource\RelationManagers;

class SongCommentResource extends Resource
{
    protected static ?string $model = SongComment::class;

     public static function getNavigationGroup(): ?string
    {
        return 'Letra Musika';
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel = 'Komentariu';
    protected static ?string $pluralModelLabel = 'Komentariu';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Select::make('article_id')
                ->relationship('song', 'title')
                ->required()
                ->label('Titulu'),

            Forms\Components\Select::make('author_id')
                ->relationship('user', 'username')
                ->required()
                ->label('Autor Komentariu'),

            Forms\Components\Textarea::make('body')
                ->required()
                ->label('Konteudu Komentariu')
                ->rows(4),

            Forms\Components\Select::make('parent_id')
                ->relationship('parent', 'body')
                ->label('Resposta')
                ->searchable()
                ->preload()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\TextColumn::make('id')->label('Nu.'),
                Tables\Columns\TextColumn::make('user.username')->label('Autor'),
                Tables\Columns\TextColumn::make('body')->limit(50)->label('Komentariu'),
                Tables\Columns\TextColumn::make('parent.body')
                    ->limit(30)
                    ->label('Resposta husi')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')->since()->label('Kria husi'),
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
             RelationManagers\RepliesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSongComments::route('/'),
            'create' => Pages\CreateSongComment::route('/create'),
            'edit' => Pages\EditSongComment::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['author_id'] = Auth::id();
        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['author_id'] = Auth::id();
        return $data;
    }


    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
