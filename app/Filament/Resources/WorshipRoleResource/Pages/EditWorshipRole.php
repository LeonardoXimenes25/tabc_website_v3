<?php

namespace App\Filament\Resources\WorshipRoleResource\Pages;

use App\Filament\Resources\WorshipRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorshipRole extends EditRecord
{
    protected static string $resource = WorshipRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
