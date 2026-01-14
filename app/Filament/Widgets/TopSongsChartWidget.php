<?php

namespace App\Filament\Widgets;

use App\Models\Song;
use Filament\Widgets\ChartWidget;

class TopSongsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Top 10 Songs by Plays';

    protected function getData(): array
    {
        $songs = Song::where('is_public', true)
            ->where('approval_status', 'approved')
            ->orderBy('plays_count', 'desc')
            ->take(10)
            ->get();

        $labels = $songs->pluck('title')->map(function($title) {
            return strlen($title) > 20 ? substr($title, 0, 20) . '...' : $title;
        })->toArray();
        $data = $songs->pluck('plays_count')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Plays',
                    'data' => $data,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.8)',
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
