<?php

namespace App\Filament\Resources\CategorySongResource\Pages;

use App\Filament\Resources\CategorySongResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCategorySongs extends ListRecords
{
    protected static string $resource = CategorySongResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Aumenta Dadus'),
        ];
    }
}
