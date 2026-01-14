<?php

namespace App\Filament\Resources\AlbumResource\Pages;

use App\Filament\Resources\AlbumResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAlbum extends CreateRecord
{
    protected static string $resource = AlbumResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        
        // Auto-set user_id and artist_id for artists
        if ($user && $user->isArtist()) {
            $data['user_id'] = $user->id;
            $data['artist_id'] = $user->artistProfile?->id;
        }

        return $data;
    }
}
