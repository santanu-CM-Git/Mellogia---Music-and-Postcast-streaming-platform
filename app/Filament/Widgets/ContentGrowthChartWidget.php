<?php

namespace App\Filament\Widgets;

use App\Models\Album;
use App\Models\Playlist;
use App\Models\Song;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ContentGrowthChartWidget extends ChartWidget
{
    protected ?string $heading = 'Content Growth';

    protected function getData(): array
    {
        $startDate = request()->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request()->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Convert to Carbon
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        $songData = Song::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $albumData = Album::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $playlistData = Playlist::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $labels = [];
        $songs = [];
        $albums = [];
        $playlists = [];

        // Generate labels for all dates in range
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            $labels[] = $currentDate->format('M d');
            $songs[] = $songData[$dateStr] ?? 0;
            $albums[] = $albumData[$dateStr] ?? 0;
            $playlists[] = $playlistData[$dateStr] ?? 0;
            $currentDate->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Songs',
                    'data' => $songs,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
                [
                    'label' => 'Albums',
                    'data' => $albums,
                    'backgroundColor' => 'rgba(245, 158, 11, 0.5)',
                    'borderColor' => 'rgb(245, 158, 11)',
                ],
                [
                    'label' => 'Playlists',
                    'data' => $playlists,
                    'backgroundColor' => 'rgba(139, 92, 246, 0.5)',
                    'borderColor' => 'rgb(139, 92, 246)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
