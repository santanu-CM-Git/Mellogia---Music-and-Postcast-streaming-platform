<?php

namespace App\Filament\Widgets;

use App\Models\Album;
use App\Models\Song;
use Filament\Widgets\ChartWidget;

class ApprovalStatusChartWidget extends ChartWidget
{
    protected ?string $heading = 'Content Approval Status';

    protected function getData(): array
    {
        $songStatuses = Song::selectRaw('approval_status, COUNT(*) as count')
            ->groupBy('approval_status')
            ->pluck('count', 'approval_status')
            ->toArray();

        $albumStatuses = Album::selectRaw('approval_status, COUNT(*) as count')
            ->groupBy('approval_status')
            ->pluck('count', 'approval_status')
            ->toArray();

        // Combine song and album statuses
        $allStatuses = ['approved', 'pending', 'rejected'];
        $labels = ['Approved', 'Pending', 'Rejected'];
        $songData = [];
        $albumData = [];

        foreach ($allStatuses as $status) {
            $songData[] = $songStatuses[$status] ?? 0;
            $albumData[] = $albumStatuses[$status] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Songs',
                    'data' => $songData,
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                    ],
                ],
                [
                    'label' => 'Albums',
                    'data' => $albumData,
                    'backgroundColor' => [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(251, 146, 60, 0.8)',
                        'rgba(220, 38, 38, 0.8)',
                    ],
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
