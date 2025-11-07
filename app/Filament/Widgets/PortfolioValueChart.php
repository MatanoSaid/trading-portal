<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PortfolioValueChart extends ChartWidget
{
    protected static ?string $heading = 'Portfolio Value Trend (Last 30 Days)';
    protected static ?string $pollingInterval = null;

    protected function getData(): array
    {
        // Get daily total transaction values
        $data = Transaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(total) as total_amount')
            )
            ->where('transaction_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Create labels and data for last 30 days
        $labels = [];
        $totals = [];
        
        $cumulativeTotal = 0;
        
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M j');
            
            // Find total for this date and accumulate
            $dailyData = $data->firstWhere('date', $date);
            if ($dailyData) {
                $cumulativeTotal += $dailyData->total_amount;
            }
            $totals[] = $cumulativeTotal;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Portfolio Value',
                    'data' => $totals,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor' => '#3B82F6',
                    'fill' => true,
                    'tension' => 0.4,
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