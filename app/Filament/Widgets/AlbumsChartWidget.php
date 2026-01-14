<?php

namespace App\Filament\Widgets;

use App\Models\Album;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class AlbumsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Albums Added Over Time';

    protected function getData(): array
    {
        $startDate = request()->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request()->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Convert to Carbon
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        $data = Album::selectRaw('DATE(created_at) as date, COUNT(*) as count')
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
                    'label' => 'Albums Added',
                    'data' => $counts,
                    'backgroundColor' => 'rgba(245, 158, 11, 0.5)',
                    'borderColor' => 'rgb(245, 158, 11)',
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
