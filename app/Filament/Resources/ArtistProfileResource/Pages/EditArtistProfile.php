<?php

namespace App\Filament\Resources\ArtistProfileResource\Pages;

use App\Filament\Resources\ArtistProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArtistProfile extends EditRecord
{
    protected static string $resource = ArtistProfileResource::class;

    protected ?string $originalStatus = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Store the original status before save
        $this->originalStatus = $this->record->status;

        return $data;
    }

    protected function afterSave(): void
    {
        $record = $this->record->fresh(); // Refresh to get latest data
        $user = $record->user;
        
        // Check if user exists
        if (!$user) {
            return;
        }
        
        $newStatus = $record->status;

        // If status changed from approved to pending or rejected
        if ($this->originalStatus === 'approved' && in_array($newStatus, ['pending', 'rejected'])) {
            // Update user to remove artist approval
            $user->update([
                'is_artist_approved' => false,
                'user_type' => 'normal',
            ]);
        }
        // If status changed from pending/rejected to approved
        elseif (in_array($this->originalStatus, ['pending', 'rejected']) && $newStatus === 'approved') {
            // Set default artist_type to 'normal' if not set
            if (!$record->artist_type) {
                $record->update(['artist_type' => 'normal']);
            }

            // Update user to artist type
            $user->update([
                'user_type' => 'artist',
                'is_artist_approved' => true,
            ]);
        }
    }
}

