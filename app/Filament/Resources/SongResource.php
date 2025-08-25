<?php

namespace App\Filament\Resources;

use App\Models\Song;
use App\Models\Artist;
use Filament\Forms;
use Filament\Tables;
use Illuminate\Support\Str;
use App\Models\CategorySong;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use App\Filament\Resources\SongResource\Pages\EditSong;
use App\Filament\Resources\SongResource\Pages\ListSongs;
use App\Filament\Resources\SongResource\Pages\CreateSong;
use App\Filament\Resources\SongResource\RelationManagers\SongLyricsRelationManager;

class SongResource extends Resource
{
    protected static ?string $model = Song::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';
    protected static ?string $modelLabel = 'Letra Musika';
    protected static ?string $pluralModelLabel = 'Letra Musika';

    public static function getNavigationGroup(): ?string
    {
        return 'Letra Musika';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->label('Titulu')
                    ->required()
                    ->maxLength(100)
                    ->live(onBlur: true) // hanya update saat keluar dari input, bukan setiap ketik
                    ->afterStateUpdated(fn ($state, $get, $set) => 
                        empty($get('slug')) ? $set('slug', Str::slug($state)) : null
                    ),

                Select::make('artists')
                    ->label('Artista')
                    ->multiple()
                    ->relationship('artists', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                    
                Forms\Components\RichEditor::make('body')
                    ->label('Letra Musika')
                    ->required()
                    ->toolbarButtons([
                        'attachFiles', 'bold', 'bulletList', 'h2', 'h3',
                        'italic', 'link', 'orderedList', 'redo',
                        'strike', 'underline', 'undo', 'html',
                    ]),

                
                Select::make('categorysong_id')
                    ->label('Kategoria')
                    ->options(function () {
                        return CategorySong::all()->mapWithKeys(fn ($cat) => [$cat->id => "{$cat->code} - {$cat->name}"]);
                    })
                    ->searchable()
                    ->required(),

                FileUpload::make('image_cover')
                    ->label('Imajen Cover Lagu')
                    ->image()
                    ->directory('songs')
                    ->maxSize(2048)
                    ->nullable()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('800'),

                TextInput::make('year')
                    ->label('Tinan')
                    ->numeric()
                    ->minValue(1900)
                    ->maxValue(date('Y'))
                    ->nullable(),

                TextInput::make('youtube_embed')
                    ->label('YouTube Video URL')
                    ->url()
                    ->nullable()
                    ->helperText('Hatama link YouTube iha nee'),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required(),

                DatePicker::make('published_at')
                    ->label('Data Publika')
                    ->nullable()
                    ->displayFormat('d-M-Y'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Song::with(['categorysong', 'author', 'artists']))
            ->columns([
                TextColumn::make('id')->label('Nu.')->sortable(),

                TextColumn::make('title')
                    ->label('Titulu')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('artists.name')
                    ->label('Artista')
                    ->badge()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('categorysong.name')
                    ->label('Kategoria')
                    ->sortable(),

                ImageColumn::make('image_cover')
                    ->label('Imajen')
                    ->size(50)
                    ->getStateUsing(fn ($record) => $record->image_cover ? asset('storage/' . $record->image_cover) : null)
                    ->extraAttributes(['style' => 'border-radius:8px; object-fit: cover;']),

                TextColumn::make('year')->label('Tinan')->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                        'danger' => 'archived',
                    ])
                    ->sortable()
                    ->searchable(),

                TextColumn::make('published_at')
                    ->label('Data Publika')
                    ->dateTime('d-M-Y')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Data Kria')
                    ->dateTime('d-M-Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Status')->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                    'archived' => 'Archived',
                ]),
                Tables\Filters\SelectFilter::make('categorysong_id')
                    ->label('Kategoria')
                    ->relationship('categorysong', 'name')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSongs::route('/'),
            'create' => CreateSong::route('/create'),
            'edit' => EditSong::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['author_id'] = Auth::id();
        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if (!isset($data['author_id'])) {
            $data['author_id'] = Auth::id();
        }

        return $data;
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
