<?php

namespace App\Filament\Widgets;

use App\Models\Album;
use App\Models\ArtistProfile;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalSongs = Song::count();
        $totalArtists = ArtistProfile::where('status', 'approved')->count();
        $totalAlbums = Album::count();
        $totalUsers = User::count();
        $totalPlaylists = Playlist::count();
        $totalPlays = Song::sum('plays_count');
        $approvedSongs = Song::where('approval_status', 'approved')->count();
        $publicSongs = Song::where('is_public', true)->count();
        $activeSubscriptions = User::whereNotNull('subscription_id')
            ->where(function($q) {
                $q->whereNull('subscription_expires_at')
                  ->orWhere('subscription_expires_at', '>', now());
            })
            ->count();
        $trialUsers = User::whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '>', now())
            ->count();

        return [
            Stat::make('Total Songs', Number::format($totalSongs))
                ->description('All songs in the system')
                ->descriptionIcon('heroicon-m-musical-note')
                ->color('success'),

            Stat::make('Total Artists', Number::format($totalArtists))
                ->description('Registered artists')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Total Albums', Number::format($totalAlbums))
                ->description('All albums')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('warning'),

            Stat::make('Total Users', Number::format($totalUsers))
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Total Plays', Number::format($totalPlays))
                ->description('Total song plays')
                ->descriptionIcon('heroicon-m-play')
                ->color('success'),

            Stat::make('Approved Songs', Number::format($approvedSongs))
                ->description($totalSongs > 0 ? Number::percentage(($approvedSongs / $totalSongs) * 100, precision: 1) . ' of total' : '0%')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color($approvedSongs > 0 ? 'success' : 'gray'),

            Stat::make('Public Songs', Number::format($publicSongs))
                ->description($totalSongs > 0 ? Number::percentage(($publicSongs / $totalSongs) * 100, precision: 1) . ' of total' : '0%')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color($publicSongs > 0 ? 'info' : 'gray'),

            Stat::make('Active Subscriptions', Number::format($activeSubscriptions))
                ->description('Users with active subscriptions')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('success'),

            Stat::make('Trial Users', Number::format($trialUsers))
                ->description('Users on trial period')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Total Playlists', Number::format($totalPlaylists))
                ->description('All playlists created')
                ->descriptionIcon('heroicon-m-list-bullet')
                ->color('info'),
        ];
    }
}
