<?php

namespace App\Filament\Resources\WorshipTypeResource\Pages;

use App\Filament\Resources\WorshipTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWorshipTypes extends ListRecords
{
    protected static string $resource = WorshipTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Aumenta Dadus'),
        ];
    }
}
