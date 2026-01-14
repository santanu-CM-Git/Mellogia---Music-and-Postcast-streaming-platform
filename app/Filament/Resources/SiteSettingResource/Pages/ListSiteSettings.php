<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Resources\Pages\ListRecords;

class ListSiteSettings extends ListRecords
{
    protected static string $resource = SiteSettingResource::class;

    public function mount(): void
    {
        // Redirect to edit page immediately
        $settingsRecord = SiteSetting::first();
        if (!$settingsRecord) {
            $settingsRecord = SiteSetting::create(['key' => 'settings', 'value' => '']);
        }
        
        $this->redirect(SiteSettingResource::getUrl('edit', ['record' => $settingsRecord->id]));
    }
}

