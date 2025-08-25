<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancialReportResource\Pages;
use App\Models\FinancialReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class FinancialReportResource extends Resource
{
    protected static ?string $model = FinancialReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $modelLabel = 'Relatoriu Semanal';
    protected static ?string $pluralModelLabel = 'Relatoriu Semanal';
    protected static ?string $navigationGroup = 'Relatoriu Orsamentu';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('description')
                ->required()
                ->label('Deskripsaun'),

            Forms\Components\DatePicker::make('start_date')
                ->required()
                ->label('Data hahu'),

            Forms\Components\DatePicker::make('end_date')
                ->required()
                ->label('Data Remata'),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'submitted' => 'Submite',
                    'approved' => 'Aprova',
                    'published' => 'Publika',
                    'archived' => 'Arkivu',
                ])
                ->default('draft')
                ->hidden(),

            // REPEATER EVENTS
            Forms\Components\Repeater::make('events')
                ->relationship()
                ->lazy() // render hanya saat dibuka
                ->label('Lista Misa no Kultu')
                ->defaultItems(0) // jangan render item default
                ->collapsible()
                ->reorderable()
                ->columnSpan('full')
                ->schema([
                    Forms\Components\DatePicker::make('date')->required()->label('Data'),
                    Forms\Components\TextInput::make('attendance')->numeric()->label('Atendimentu'),

                    Forms\Components\Select::make('worship_type_id')
                        ->relationship('worshipType', 'name')
                        ->label('Tipu Misa')
                        ->searchable()
                        ->preload()
                        ->placeholder('Bele mamuk se laos misa'),

                    Forms\Components\Select::make('fellowship_type_id')
                        ->relationship('fellowshipType', 'name')
                        ->label('Tipu Kultu')
                        ->searchable()
                        ->preload()
                        ->placeholder('Bele mamuk se laos kultu'),

                    // REPEATER OFFERINGS
                    Forms\Components\Repeater::make('offerings')
                        ->relationship()
                        ->lazy() // render hanya saat dibuka
                        ->label('Oferta')
                        ->defaultItems(0)
                        ->collapsible()
                        ->reorderable()
                        ->columnSpan('full')
                        ->schema([
                            Forms\Components\TextInput::make('name')->required()->label('Tipu Oferta'),
                            Forms\Components\TextInput::make('amount')->required()->numeric()->label('Total (USD)'),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->searchable()->label('Nu. '),
                Tables\Columns\TextColumn::make('description')->searchable()->label('Deskripsaun'),
                Tables\Columns\TextColumn::make('start_date')->date('d-m-Y')->label('Data hahu'),
                Tables\Columns\TextColumn::make('end_date')->date('d-m-Y')->label('Data remata'),
                Tables\Columns\TextColumn::make('status')->badge()->label('Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),

                Tables\Actions\Action::make('submit')
                    ->label('Submit Majelis')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->visible(fn (FinancialReport $record) =>
                        $record->status === 'draft' && Auth::check() && Auth::user()->role === 'admin'
                    )
                    ->requiresConfirmation()
                    ->action(fn (FinancialReport $record) =>
                        $record->update(['status' => 'submitted'])
                    ),

                Tables\Actions\Action::make('approve')
                    ->label('Aprova Relatoriu')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (FinancialReport $record) =>
                        $record->status === 'submitted' && Auth::check() && Auth::user()->role === 'majelis'
                    )
                    ->requiresConfirmation()
                    ->action(fn (FinancialReport $record) =>
                        $record->update(['status' => 'approved', 'approved_at' => now()])
                    ),

                Tables\Actions\Action::make('publish')
                    ->label('Imprimir')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->url(fn ($record) => route('report.financial.pdf', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (FinancialReport $record) => $record->status === 'approved')
                    ->requiresConfirmation()
                    ->action(fn (FinancialReport $record) =>
                        $record->update(['status' => 'published', 'published_at' => now()])
                    ),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Apaga'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFinancialReports::route('/'),
            'create' => Pages\CreateFinancialReport::route('/create'),
            'edit' => Pages\EditFinancialReport::route('/{record}/edit'),
        ];
    }
}
