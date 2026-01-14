<?php

namespace App\Filament\Widgets;

use App\Models\ArtistProfile;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopArtistsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Top 10 Artists by Song Count';

    protected function getData(): array
    {
        $artists = ArtistProfile::where('status', 'approved')->withCount('songs')
            ->orderBy('songs_count', 'desc')
            ->take(10)
            ->get();

        $labels = $artists->pluck('artist_name')->toArray();
        $data = $artists->pluck('songs_count')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Songs',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(20, 184, 166, 0.8)',
                        'rgba(251, 146, 60, 0.8)',
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
