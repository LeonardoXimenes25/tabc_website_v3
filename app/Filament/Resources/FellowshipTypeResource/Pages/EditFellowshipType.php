<?php

namespace App\Filament\Resources\FellowshipTypeResource\Pages;

use App\Filament\Resources\FellowshipTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFellowshipType extends EditRecord
{
    protected static string $resource = FellowshipTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
