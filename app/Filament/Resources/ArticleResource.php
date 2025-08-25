<?php

namespace App\Filament\Resources;

use App\Models\Article;
use App\Models\Category;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Filament\Resources\ArticleResource\Pages;
use Filament\Forms\FormsComponent;
use Filament\Tables\Columns\ImageColumn;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $modelLabel = 'Artigu Espiritual';
    protected static ?string $pluralModelLabel = 'Artigu Espiritual';

    public static function getNavigationGroup(): ?string
    {
        return 'Artigu Espiritual';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Titulu')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $get, $set) => blank($get('slug')) && $set('slug', Str::slug($state)))
                ->maxLength(255),

            Forms\Components\Select::make('category_id')
                ->label('Kategoria')
                ->options(function () {
                    return Category::all()->mapWithKeys(function ($cat) {
                        return [$cat->id => "{$cat->code} - {$cat->name}"];
                    });
                })
                ->searchable()
                ->required(),

            Forms\Components\RichEditor::make('body')
                ->label('Konteudu')
                ->required()
                ->toolbarButtons([
                    'attachFiles', 'bold', 'bulletList', 'h2', 'h3',
                    'italic', 'link', 'orderedList', 'redo',
                    'strike', 'underline', 'undo', 'html',
                ]),

            
            Forms\Components\FileUpload::make('image_url')
                    ->label('Upload Imajen')
                    ->image()
                    ->directory('articles')
                    ->maxSize(2048)
                    ->nullable()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('800'),

            Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required(),

            Forms\Components\DateTimePicker::make('published_at')
                ->label('Data Publika')
                ->nullable(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Article::with('category'))
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Nu.')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Titulu')
                    ->sortable()
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategoria')
                    ->sortable()
                    ->badge()
                    ->searchable(),

                Tables\Columns\TextColumn::make('body')
                    ->label('Kontendu')
                    ->formatStateUsing(fn ($state) => Str::limit(strip_tags($state), 50))
                    ->wrap(),

              ImageColumn::make('image_url')
                    ->label('Imajen')
                    ->size(50)
                    ->getStateUsing(fn ($record) => $record->image_url ? asset('storage/' . $record->image_url) : null)
                    ->extraAttributes(['style' => 'border-radius:8px; object-fit: cover;']),

                    Tables\Columns\TextColumn::make('status')
                        ->label('Status')
                        ->colors([
                            'secondary' => 'draft',
                            'success' => 'published',
                            'danger' => 'archived',
                        ])
                        ->sortable()
                        ->searchable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Data Publika')
                    ->dateTime('d-M-Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data Kria')
                    ->dateTime('d-M-Y')
                    ->sortable(),

            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Dadus mamuk')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategoria')
                    ->options(fn () =>
                        Category::all()->mapWithKeys(fn ($cat) =>
                            [$cat->id => "{$cat->code} - {$cat->name}"])),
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

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit'   => Pages\EditArticle::route('/{record}/edit'),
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

    if ($data['status'] === 'published' && empty($data['published_at'])) {
        $data['published_at'] = now();
    }

    return $data;
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
