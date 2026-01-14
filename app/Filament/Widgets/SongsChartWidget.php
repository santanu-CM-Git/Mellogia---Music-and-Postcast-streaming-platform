<?php

namespace App\Filament\Widgets;

use App\Models\Song;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SongsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Songs Added Over Time';

    protected function getData(): array
    {
        // Get date range from query parameters or use current month as default
        $startDate = request()->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request()->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Convert to Carbon
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        $data = Song::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $counts = [];

        // Generate labels for all dates in range
        $currentDate = $startDate->copy();
        $daysDiff = $startDate->diffInDays($endDate);
        
        // If range is too large, group by week or month
        if ($daysDiff > 90) {
            // Group by month
            $data = Song::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get();

            $currentDate = $startDate->copy()->startOfMonth();
            while ($currentDate->lte($endDate)) {
                $labels[] = $currentDate->format('M Y');
                $count = $data->first(function($item) use ($currentDate) {
                    return $item->year == $currentDate->year && $item->month == $currentDate->month;
                });
                $counts[] = $count ? $count->count : 0;
                $currentDate->addMonth();
            }
        } elseif ($daysDiff > 30) {
            // Group by week
            $data = Song::selectRaw('YEARWEEK(created_at) as week, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('week')
                ->orderBy('week')
                ->get();

            $currentDate = $startDate->copy()->startOfWeek();
            while ($currentDate->lte($endDate)) {
                $labels[] = $currentDate->format('M d');
                $week = $currentDate->format('oW');
                $count = $data->first(function($item) use ($week) {
                    return $item->week == $week;
                });
                $counts[] = $count ? $count->count : 0;
                $currentDate->addWeek();
            }
        } else {
            // Group by day
            while ($currentDate->lte($endDate)) {
                $dateStr = $currentDate->format('Y-m-d');
                $labels[] = $currentDate->format('M d');
                $counts[] = $data->firstWhere('date', $dateStr)->count ?? 0;
                $currentDate->addDay();
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Songs Added',
                    'data' => $counts,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public function getDescription(): ?string
    {
        return 'Filter by adding ?start_date=YYYY-MM-DD&end_date=YYYY-MM-DD to the URL. Defaults to current month.';
    }
}
