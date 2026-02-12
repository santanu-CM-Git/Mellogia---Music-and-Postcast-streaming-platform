<?php

namespace App\Filament\Resources\PodcastResource\Pages;

use App\Filament\Resources\PodcastResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPodcast extends ViewRecord
{
    protected static string $resource = PodcastResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('toggle_public')
                ->label(fn () => $this->record->is_public ? 'Make Private' : 'Make Public')
                ->icon(fn () => $this->record->is_public ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                ->color('warning')
                ->action(function () {
                    $this->record->update([
                        'is_public' => !$this->record->is_public,
                    ]);
                    $this->refreshFormData(['is_public']);
                })
                ->requiresConfirmation(),

            Actions\DeleteAction::make(),
        ];
    }
}
