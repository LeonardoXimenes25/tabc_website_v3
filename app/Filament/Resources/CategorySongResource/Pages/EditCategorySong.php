<?php

namespace App\Filament\Resources\CategorySongResource\Pages;

use App\Filament\Resources\CategorySongResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCategorySong extends EditRecord
{
    protected static string $resource = CategorySongResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('Apaga'),
        ];
    }
}
