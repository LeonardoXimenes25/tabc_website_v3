<?php

namespace App\Filament\Resources\FellowshipResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\FellowshipResource;

class CreateFellowship extends CreateRecord
{
    protected static string $resource = FellowshipResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set author_id otomatis dari user yang login
        $data['author_id'] = Auth::id();
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        // arahkan ke halaman index setelah create sukses
        return $this->getResource()::getUrl('index');
    }
}
