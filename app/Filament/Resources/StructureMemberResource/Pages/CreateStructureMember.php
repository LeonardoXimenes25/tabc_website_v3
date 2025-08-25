<?php

namespace App\Filament\Resources\StructureMemberResource\Pages;

use App\Filament\Resources\StructureMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStructureMember extends CreateRecord
{
    protected static string $resource = StructureMemberResource::class;

    protected function getRedirectUrl(): string
    {
        // arahkan ke halaman index setelah create sukses
        return $this->getResource()::getUrl('index');
    }
}
