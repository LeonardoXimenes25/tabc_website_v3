<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Worship;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Resources\WorshipResource\Pages;

class WorshipResource extends Resource
{
    protected static ?string $model = Worship::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel = 'Misa';
    protected static ?string $pluralModelLabel = 'Misa';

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
            ->get()
            ->mapWithKeys(fn ($user) => [
                $user->id => $user->username,
            ])
            ->toArray();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Grid::make(2)->schema([
                DatePicker::make('date')
                    ->label('Data Misa')
                    ->required(),

                TimePicker::make('start_time')
                ->label('Hora Inisiu')    // Waktu mulai
                ->required(),

                TimePicker::make('end_time')
                    ->label('Hora Remata')    // Waktu selesai
                    ->required(),

            Select::make('worship_type_id')
                ->label('Tipu Kultu')
                ->options(\App\Models\WorshipType::pluck('name', 'id')->toArray())
                ->searchable()
                ->required(),
            ]),

            TextInput::make('theme')
                ->label('Tema')
                ->required(),

            TextInput::make('bible_verse')
                ->label('Versu Biblia')
                ->required(),

            Grid::make(2)->schema([
                Select::make('preacher_id')
                    ->label('Pregador')
                    ->options(self::getUsersByRole('PRE')) // kode role untuk pregador
                    ->searchable(),

                Select::make('liturgist_id')
                    ->label('Liturgia')
                    ->options(self::getUsersByRole('LIT')) // contoh kode role liturgist
                    ->searchable(),

                Select::make('singer_id')
                    ->label('Kantador')
                    ->options(self::getUsersByRole('KAN')) // contoh kode role singer
                    ->searchable(),

                Select::make('musician_id')
                    ->label('Tokador')
                    ->options(self::getUsersByRole('MUS')) // contoh kode role musician
                    ->searchable(),

                Select::make('greeter_id')
                    ->label('Simu Tamu')
                    ->options(self::getUsersByRole('ST')) // contoh kode role greeter
                    ->searchable(),

                Select::make('collector_id')
                    ->label('Ofertor')
                    ->options(self::getUsersByRole('OFE')) // kode role ofertor
                    ->searchable(),

                Select::make('offering_prayer_id')
                    ->label('Orasaun Ofertoriu')
                    ->options(self::getUsersByRole('OPR')) // contoh kode role offering prayer
                    ->searchable(),

                Select::make('lcd_operator_id')
                    ->label('Operador LCD')
                    ->options(self::getUsersByRole('LCD')) // contoh kode role lcd operator
                    ->searchable(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')
                    ->label('Nu.')
                    ->sortable(),

                TextColumn::make('date')
                    ->label('Data Misa')
                    ->date('d-m-y')
                    ->sortable(),

                TextColumn::make('start_time')
                        ->label('Hora Inisiu')
                        ->time('H:i')
                        ->sortable(),

                TextColumn::make('end_time')
                    ->label('Hora Remata')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('type.name')
                    ->label('Tipu Misa')
                    ->sortable(),

                TextColumn::make('theme')
                    ->label('Tema'),

                TextColumn::make('bible_verse')
                    ->label('Versu Biblia'),

                TextColumn::make('author.username')
                    ->label('Autor')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('preacher.username')->label('Pregador'),
                TextColumn::make('liturgist.username')->label('Liturgia'),
                TextColumn::make('singer.username')->label('Kantador'),
                TextColumn::make('musician.username')->label('Tokador'),
                TextColumn::make('greeter.username')->label('Simu Tamu'),
                TextColumn::make('collector.username')->label('Ofertor'),
                TextColumn::make('offeringPrayer.username')->label('Orasaun Ofertoriu'),
                TextColumn::make('lcdOperator.username')->label('Operador LCD'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('worship_type_id')
                    ->label('Tipu Misa')
                    ->relationship('type', 'name'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListWorships::route('/'),
            'create' => Pages\CreateWorship::route('/create'),
            'edit'   => Pages\EditWorship::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return Filament::auth()?->user()?->role === 'admin';
    }
}
