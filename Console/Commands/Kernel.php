<?php

protected $commands = [
    \App\Console\Commands\UpdateStockPrices::class,
    \App\Console\Commands\UpdateMarketNews::class,
];

protected function schedule(Schedule $schedule)
{
    // Update stock prices every 5 minutes during market hours (9:30 AM to 4:00 PM ET, Mon-Fri)
    $schedule->command('stocks:update-prices')
             ->weekdays()
             ->between('9:30', '16:00')
             ->everyFiveMinutes();
             
    // Update news every hour
    $schedule->command('news:update')->hourly();
}