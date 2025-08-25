<?php

namespace App\Filament\Resources\WorshipTypeResource\Pages;

use App\Filament\Resources\WorshipTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorshipType extends EditRecord
{
    protected static string $resource = WorshipTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
