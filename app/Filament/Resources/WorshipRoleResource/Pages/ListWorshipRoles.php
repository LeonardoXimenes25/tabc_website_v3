<?php

namespace App\Filament\Resources\WorshipRoleResource\Pages;

use App\Filament\Resources\WorshipRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWorshipRoles extends ListRecords
{
    protected static string $resource = WorshipRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Aumenta Dadus'),
        ];
    }
}
