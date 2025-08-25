<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use App\Models\StructureMember;
use Filament\Resources\Resource;
use App\Filament\Resources\StructureMemberResource\Pages;

class StructureMemberResource extends Resource
{
    protected static ?string $model = StructureMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $modelLabel = 'Estrutura Membru';
    protected static ?string $pluralModelLabel = 'Estrutura Membru';
    protected static ?string $navigationGroup = 'Estrutura Igreja';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('author_id')
                ->label('Naran')
                ->options(\App\Models\User::pluck('username', 'id')->toArray())
                ->searchable()
                ->required(),

            Forms\Components\Select::make('position_id')
                ->label('Posizaun')
                ->options(\App\Models\Position::pluck('name', 'id')->toArray())
                ->searchable()
                ->required(),

            Forms\Components\DatePicker::make('start_date')
                ->label('Data Hahu')
                ->required(),

            Forms\Components\DatePicker::make('end_date')
                ->label('Data Ramata')
                ->nullable(),

            Forms\Components\Select::make('status')
                ->label('Estatuta')
                ->options([
                    'active' => 'Ativa',
                    'inactive' => 'Inativa',
                ])
                ->default('active')
                ->required(),

            Forms\Components\FileUpload::make('image')
                ->label('Foto')
                ->image()
                ->directory('structure_members')
                ->nullable(),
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

                Tables\Columns\TextColumn::make('user.username')
                    ->label('Naran')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('position.name')
                    ->label('Posizaun')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Data Hahu')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Data Ramata')
                    ->date('d M Y')
                    ->default('-'),

                Tables\Columns\ImageColumn::make('image')
                    ->label('Imajen')
                    ->circular()
                    ->size(50),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estatuta')
                    ->colors([
                        'success' => 'Ativa',
                        'danger' => 'Inativa',
                    ])
                    ->sortable(),
            ])
            ->defaultSort('start_date', 'desc')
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
            'index'  => Pages\ListStructureMembers::route('/'),
            'create' => Pages\CreateStructureMember::route('/create'),
            'edit'   => Pages\EditStructureMember::route('/{record}/edit'),
        ];
    }

     public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
