<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Cat;
use App\Models\Order;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Total Customer',
                User::role('customer')->count()
            )
                ->description('Customer terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make(
                'Total Kucing',
                Cat::count()
            )
                ->description('Data kucing')
                ->descriptionIcon('heroicon-m-heart')
                ->color('success'),

            Stat::make(
                'Total Pesanan',
                Order::count()
            )
                ->description('Semua booking')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'),

            Stat::make(
                'Total Pendapatan',
                'Rp ' . number_format(
                    Order::where('status', 'completed')->sum('total_amount'),
                    0,
                    ',',
                    '.'
                )
            )
                ->description('Pesanan selesai')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('danger'),

        ];
    }
}