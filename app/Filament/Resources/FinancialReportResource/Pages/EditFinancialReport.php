<?php

namespace App\Filament\Resources\FinancialReportResource\Pages;

use App\Filament\Resources\FinancialReportResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditFinancialReport extends EditRecord
{
    protected static string $resource = FinancialReportResource::class;

    // Load relasi sekali untuk optimasi repeater
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $this->record->loadMissing([
            'events.worshipType:id,name',
            'events.fellowshipType:id,name',
            'events.offerings:id,event_id,name,amount',
        ]);

        return $data;
    }

    protected function getActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->label('Setujui Laporan')
                ->color('success')
                ->visible(fn () => Auth::user()->role === 'majelis' && $this->record->status === 'submitted')
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update([
                        'status' => 'approved',
                        'approved_at' => now(),
                    ]);
                    $this->notify('success', 'Laporan berhasil disetujui');
                    $this->redirect($this->getResource()::getUrl('index'));
                }),

            Actions\Action::make('reject')
                ->label('Tolak Laporan')
                ->color('danger')
                ->visible(fn () => Auth::user()->role === 'majelis' && $this->record->status === 'submitted')
                ->form([
                    \Filament\Forms\Components\Textarea::make('rejection_note')
                        ->label('Alasan Penolakan')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'rejected',
                        'rejection_note' => $data['rejection_note'],
                    ]);
                    $this->notify('warning', 'Laporan ditolak');
                    $this->redirect($this->getResource()::getUrl('index'));
                }),
        ];
    }
}
