<?php

namespace App\Filament\Admin\Widgets;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TestStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Active Users', User::count())
    ->description('Growth this week')
    ->descriptionIcon('heroicon-m-arrow-trending-up')
    ->color('success')
    ->chart([5, 10, 8, 12, 15, 18, 20])
    ->icon('heroicon-o-users'),

Stat::make('Total Orders', Order::count())
    ->description('Orders this week')
    ->descriptionIcon('heroicon-m-arrow-trending-up')
    ->color('primary')
    ->chart([3, 6, 9, 7, 12, 14, 16])
    ->icon('heroicon-o-shopping-bag'),

Stat::make('Order Items', OrderItem::count())
    ->description('Items growth')
    ->descriptionIcon('heroicon-m-arrow-trending-up')
    ->color('warning')
    ->chart([10, 20, 15, 25, 30, 28, 35])
    ->icon('heroicon-o-clipboard-document-list'),
        ];
    }
}
