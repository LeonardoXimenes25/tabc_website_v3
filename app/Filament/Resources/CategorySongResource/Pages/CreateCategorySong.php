<?php

namespace App\Filament\Resources\CategorySongResource\Pages;

use App\Filament\Resources\CategorySongResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategorySong extends CreateRecord
{
    protected static string $resource = CategorySongResource::class;
    protected function getRedirectUrl(): string
    {
        // arahkan ke halaman index setelah create sukses
        return $this->getResource()::getUrl('index');
    }
}
