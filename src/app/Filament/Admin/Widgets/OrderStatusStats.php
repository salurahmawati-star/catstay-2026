<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatusStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Pending',
                Order::where('status', 'pending')->count()
            )
                ->description('Menunggu konfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make(
                'Confirmed',
                Order::where('status', 'confirmed')->count()
            )
                ->description('Sudah dikonfirmasi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(
                'Completed',
                Order::where('status', 'completed')->count()
            )
                ->description('Pesanan selesai')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('primary'),

            Stat::make(
                'Cancelled',
                Order::where('status', 'cancelled')->count()
            )
                ->description('Pesanan dibatalkan')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

        ];
    }
}