<?php

namespace App\Filament\Resources\SongResource\Pages;

use App\Filament\Resources\SongResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSong extends ViewRecord
{
    protected static string $resource = SongResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->label('Approve & Make Public')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn () => $this->record->approval_status !== 'approved')
                ->action(function () {
                    $this->record->update([
                        'approval_status' => 'approved',
                        'is_public' => true,
                    ]);
                    $this->refreshFormData(['approval_status', 'is_public']);
                })
                ->requiresConfirmation()
                ->modalHeading('Approve Song')
                ->modalDescription('Are you sure you want to approve this song and make it public?'),

            Actions\Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => $this->record->approval_status !== 'rejected')
                ->action(function () {
                    $this->record->update([
                        'approval_status' => 'rejected',
                        'is_public' => false,
                        'album_id' => null,
                    ]);
                    $this->refreshFormData(['approval_status', 'is_public']);
                })
                ->requiresConfirmation()
                ->modalHeading('Reject Song')
                ->modalDescription('Are you sure you want to reject this song? It will also be removed from its album.'),

            Actions\Action::make('toggle_public')
                ->label(fn () => $this->record->is_public ? 'Make Private' : 'Make Public')
                ->icon(fn () => $this->record->is_public ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                ->color('warning')
                ->visible(fn () => $this->record->approval_status === 'approved')
                ->action(function () {
                    $data = ['is_public' => !$this->record->is_public];
                    if ($this->record->is_public) {
                        $data['album_id'] = null;
                    }
                    $this->record->update($data);
                    $this->refreshFormData(['is_public']);
                })
                ->requiresConfirmation(),

            Actions\DeleteAction::make(),
        ];
    }
}
