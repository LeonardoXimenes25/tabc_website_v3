<?php

namespace App\Filament\Resources\SongCommentResource\Pages;

use App\Filament\Resources\SongCommentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSongComments extends ListRecords
{
    protected static string $resource = SongCommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Komentariu'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        // arahkan ke halaman index setelah create sukses
        return $this->getResource()::getUrl('index');
    }
}
