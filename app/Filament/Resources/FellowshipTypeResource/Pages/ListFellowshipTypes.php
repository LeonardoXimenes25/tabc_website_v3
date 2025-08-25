<?php

namespace App\Filament\Resources\FellowshipTypeResource\Pages;

use App\Filament\Resources\FellowshipTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFellowshipTypes extends ListRecords
{
    protected static string $resource = FellowshipTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Aumenta Dadus'),
        ];
    }
}
