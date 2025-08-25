<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Fellowship;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use App\Filament\Resources\FellowshipResource\Pages;

class FellowshipResource extends Resource
{
    protected static ?string $model = Fellowship::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel = 'Kultu';
    protected static ?string $pluralModelLabel = 'Kultu';

    public static function getNavigationGroup(): ?string
    {
        return 'Orariu Misa';
    }

    /**
     * Helper untuk mengambil user berdasarkan kode role worship.
     */
    protected static function getUsersByRole(string $code): array
    {
        return User::whereHas('worshipRoles', fn ($q) => $q->where('code', $code))
            ->orderBy('username')
            ->pluck('username', 'id')
            ->toArray();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            DatePicker::make('date')
                ->label('Data Kultu')
                ->required(),

            TimePicker::make('start_time')
                ->label('Oras Hahu')    // Waktu mulai
                ->required(),

            TimePicker::make('end_time')
                ->label('Oras Remata')    // Waktu selesai
                ->required(),

            Select::make('fellowship_type_id')
                ->label('Tipu Kultu')
                ->options(\App\Models\FellowshipType::pluck('name', 'id')->toArray())
                ->searchable()
                ->required(),

            TextInput::make('theme')
                ->label('Tema')
                ->required(),

            TextInput::make('bible_verse')
                ->label('Versu Biblia')
                ->required(),

            Select::make('preacher_id')
                ->label('Pregador')
                ->options(self::getUsersByRole('PRE')) // kode role untuk preacher / pastor
                ->searchable()
                ->required(),

            Select::make('mc_id')
                ->label('MC')
                ->options(self::getUsersByRole('MC'))
                ->searchable()
                ->required(),

            Select::make('musician_id')
                ->label('Tokador')
                ->options(self::getUsersByRole('MUS'))
                ->searchable()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Nu.')->sortable()->searchable(),
                TextColumn::make('date')->label('Data Kultu')->date('d-m-y')->sortable()->searchable(),
                TextColumn::make('start_time')
                        ->label('Hora Inisiu')
                        ->time('H:i')
                        ->sortable(),

                TextColumn::make('end_time')
                    ->label('Hora Remata')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('theme')->label('Tema'),
                TextColumn::make('bible_verse')->label('Versu Biblia'),
                
                TextColumn::make('preacher.username')->label('Pregador'),
                TextColumn::make('mc.username')->label('MC'),
                TextColumn::make('musician.username')->label('Tokador'),
            ])
            ->defaultSort('date', 'desc')
            ->emptyStateHeading('Dadus mamuk')
            ->filters([])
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
            'index'  => Pages\ListFellowships::route('/'),
            'create' => Pages\CreateFellowship::route('/create'),
            'edit'   => Pages\EditFellowship::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
