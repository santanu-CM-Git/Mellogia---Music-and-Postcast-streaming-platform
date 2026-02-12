<?php

namespace App\Filament\Resources\AlbumResource\Pages;

use App\Filament\Resources\AlbumResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAlbum extends ViewRecord
{
    protected static string $resource = AlbumResource::class;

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
                ->modalHeading('Approve Album')
                ->modalDescription('Are you sure you want to approve this album and make it public?'),

            Actions\Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn () => $this->record->approval_status !== 'rejected')
                ->action(function () {
                    $this->record->update([
                        'approval_status' => 'rejected',
                        'is_public' => false,
                    ]);
                    $this->refreshFormData(['approval_status', 'is_public']);
                })
                ->requiresConfirmation()
                ->modalHeading('Reject Album')
                ->modalDescription('Are you sure you want to reject this album?'),

            Actions\Action::make('toggle_public')
                ->label(fn () => $this->record->is_public ? 'Make Private' : 'Make Public')
                ->icon(fn () => $this->record->is_public ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                ->color('warning')
                ->visible(fn () => $this->record->approval_status === 'approved')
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
