<?php

namespace App\Filament\Resources\SongCommentResource\Pages;

use App\Filament\Resources\SongCommentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSongComment extends EditRecord
{
    protected static string $resource = SongCommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        // arahkan ke halaman index setelah create sukses
        return $this->getResource()::getUrl('index');
    }
}
