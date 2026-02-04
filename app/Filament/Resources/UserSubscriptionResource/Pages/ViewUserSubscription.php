<?php

namespace App\Filament\Resources\UserSubscriptionResource\Pages;

use App\Filament\Resources\UserSubscriptionResource;
use Filament\Resources\Pages\ViewRecord;

class ViewUserSubscription extends ViewRecord
{
    protected static string $resource = UserSubscriptionResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;
        $data['user'] = $data['user'] ?? [];
        $data['user']['name'] = $user?->name ?? $user?->email ?? '—';
        $data['user']['email'] = $user?->email ?? '—';

        return $data;
    }
}
