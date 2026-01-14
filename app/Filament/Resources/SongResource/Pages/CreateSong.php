<?php

namespace App\Filament\Resources\SongResource\Pages;

use App\Filament\Resources\SongResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSong extends CreateRecord
{
    protected static string $resource = SongResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        
        // Auto-set user_id for artists
        if ($user && $user->isArtist()) {
            $data['user_id'] = $user->id;
            $data['artist_id'] = $user->artistProfile?->id;
        }

        return $data;
    }
}
