<?php

namespace App\Filament\Resources\WorshipResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\WorshipResource;

class CreateWorship extends CreateRecord
{
    protected static string $resource = WorshipResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
        {
            $data['author_id'] = Auth::id();
            return $data;
        }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
