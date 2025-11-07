<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TransactionChart extends ChartWidget
{
    protected static ?string $heading = 'Transactions (Last 30 Days)';
    protected static ?string $pollingInterval = null;

    protected function getData(): array
    {
        // Get buy transactions per day for last 30 days
        $buyData = Transaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('type', 'buy')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Get sell transactions per day for last 30 days
        $sellData = Transaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('type', 'sell')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Create labels for last 30 days
        $labels = [];
        $buyCounts = [];
        $sellCounts = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M j');
            
            // Find buy count for this date
            $buyCount = $buyData->firstWhere('date', $date);
            $buyCounts[] = $buyCount ? $buyCount->count : 0;
            
            // Find sell count for this date
            $sellCount = $sellData->firstWhere('date', $date);
            $sellCounts[] = $sellCount ? $sellCount->count : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Buy Transactions',
                    'data' => $buyCounts,
                    'backgroundColor' => '#10B981',
                    'borderColor' => '#10B981',
                    'fill' => false,
                ],
                [
                    'label' => 'Sell Transactions',
                    'data' => $sellCounts,
                    'backgroundColor' => '#EF4444',
                    'borderColor' => '#EF4444',
                    'fill' => false,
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