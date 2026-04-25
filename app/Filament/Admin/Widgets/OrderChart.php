<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class OrderChart extends ChartWidget
{
    protected ?string $heading = 'Order Chart';

    protected function getData(): array
    {
        $data = collect(range(6, 0))->map(function ($daysAgo) {
            return Order::whereDate('created_at', Carbon::now()->subDays($daysAgo))->count();
        });
        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $data,
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99,102,241,0.2)',
                ],
            ],
            'labels' => ['6d','5d','4d','3d','2d','1d','Today'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
