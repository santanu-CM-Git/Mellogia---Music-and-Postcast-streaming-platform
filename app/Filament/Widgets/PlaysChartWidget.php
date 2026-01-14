<?php

namespace App\Filament\Widgets;

use App\Models\Song;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class PlaysChartWidget extends ChartWidget
{
    protected ?string $heading = 'Song Plays Over Time';

    protected function getData(): array
    {
        $startDate = request()->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request()->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Convert to Carbon
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        // Get plays data for the selected date range
        $data = Song::selectRaw('DATE(updated_at) as date, SUM(plays_count) as total_plays')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->where('plays_count', '>', 0)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $plays = [];

        // Generate labels for all dates in range
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            $labels[] = $currentDate->format('M d');
            $plays[] = $data->firstWhere('date', $dateStr)->total_plays ?? 0;
            $currentDate->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Plays',
                    'data' => $plays,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.5)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
