<?php

namespace App\Filament\Resources\StructureMemberResource\Pages;

use App\Filament\Resources\StructureMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStructureMember extends EditRecord
{
    protected static string $resource = StructureMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
