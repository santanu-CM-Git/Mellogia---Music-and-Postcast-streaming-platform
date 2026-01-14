<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class UserTypeChartWidget extends ChartWidget
{
    protected ?string $heading = 'User Types Distribution';

    protected function getData(): array
    {
        $normalUsers = User::where('user_type', 'normal')->count();
        $artists = User::where('user_type', 'artist')->where('is_artist_approved', true)->count();
        $pendingArtists = User::where('user_type', 'artist')->where('is_artist_approved', false)->count();
        $admins = User::where('is_admin', true)->count();

        return [
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => [$normalUsers, $artists, $pendingArtists, $admins],
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                    ],
                ],
            ],
            'labels' => ['Normal Users', 'Approved Artists', 'Pending Artists', 'Admins'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}

