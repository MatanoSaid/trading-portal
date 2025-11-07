<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TransactionStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalBuys = Transaction::where('type', 'buy')->count();
        $totalSells = Transaction::where('type', 'sell')->count();
        $totalVolume = Transaction::sum('total');
        $avgTransaction = Transaction::avg('total');

        return [
            Stat::make('Total Buys', $totalBuys)
                ->description('All buy transactions')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('Total Sells', $totalSells)
                ->description('All sell transactions')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
                
            Stat::make('Total Volume', '$' . number_format($totalVolume, 2))
                ->description('Total transaction value')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('primary'),
                
            Stat::make('Avg Transaction', '$' . number_format($avgTransaction, 2))
                ->description('Average transaction size')
                ->descriptionIcon('heroicon-m-scale')
                ->color('info'),
        ];
    }
}