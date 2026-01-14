<?php

namespace App\Filament\Widgets;

use App\Models\Playlist;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class PlaylistsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Playlists Created Over Time';

    protected function getData(): array
    {
        $startDate = request()->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request()->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Convert to Carbon
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        $data = Playlist::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $counts = [];

        // Generate labels for all dates in range
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            $labels[] = $currentDate->format('M d');
            $counts[] = $data->firstWhere('date', $dateStr)->count ?? 0;
            $currentDate->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Playlists Created',
                    'data' => $counts,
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
