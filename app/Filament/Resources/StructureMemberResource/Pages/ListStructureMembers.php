<?php

namespace App\Filament\Resources\StructureMemberResource\Pages;

use App\Filament\Resources\StructureMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStructureMembers extends ListRecords
{
    protected static string $resource = StructureMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Aumenta Dadus'),
        ];
    }
}
