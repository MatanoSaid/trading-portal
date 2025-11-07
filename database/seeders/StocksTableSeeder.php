<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;

class StocksTableSeeder extends Seeder
{
    public function run()
    {
        $stocks = [
            ['symbol' => 'AAPL', 'name' => 'Apple Inc.', 'current_price' => 150.00, 'previous_close' => 148.50, 'change' => 1.50, 'change_percent' => 1.01, 'volume' => 10000000],
            ['symbol' => 'MSFT', 'name' => 'Microsoft Corporation', 'current_price' => 300.00, 'previous_close' => 298.50, 'change' => 1.50, 'change_percent' => 0.50, 'volume' => 8000000],
            ['symbol' => 'GOOGL', 'name' => 'Alphabet Inc.', 'current_price' => 2700.00, 'previous_close' => 2680.00, 'change' => 20.00, 'change_percent' => 0.75, 'volume' => 2000000],
            ['symbol' => 'AMZN', 'name' => 'Amazon.com Inc.', 'current_price' => 3300.00, 'previous_close' => 3320.00, 'change' => -20.00, 'change_percent' => -0.60, 'volume' => 5000000],
            ['symbol' => 'TSLA', 'name' => 'Tesla Inc.', 'current_price' => 700.00, 'previous_close' => 710.00, 'change' => -10.00, 'change_percent' => -1.41, 'volume' => 12000000],
            ['symbol' => 'FB', 'name' => 'Meta Platforms Inc.', 'current_price' => 330.00, 'previous_close' => 325.00, 'change' => 5.00, 'change_percent' => 1.54, 'volume' => 15000000],
            ['symbol' => 'NVDA', 'name' => 'NVIDIA Corporation', 'current_price' => 220.00, 'previous_close' => 215.00, 'change' => 5.00, 'change_percent' => 2.33, 'volume' => 9000000],
            ['symbol' => 'JPM', 'name' => 'JPMorgan Chase & Co.', 'current_price' => 150.00, 'previous_close' => 149.50, 'change' => 0.50, 'change_percent' => 0.33, 'volume' => 7000000],
            ['symbol' => 'V', 'name' => 'Visa Inc.', 'current_price' => 230.00, 'previous_close' => 228.00, 'change' => 2.00, 'change_percent' => 0.88, 'volume' => 5000000],
            ['symbol' => 'DIS', 'name' => 'The Walt Disney Company', 'current_price' => 170.00, 'previous_close' => 172.00, 'change' => -2.00, 'change_percent' => -1.16, 'volume' => 6000000],
        ];

        foreach ($stocks as $stock) {
            Stock::firstOrCreate(
                ['symbol' => $stock['symbol']],
                $stock
            );
        }
    }
}