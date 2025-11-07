<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StockService;

class UpdateStockPrices extends Command
{
    protected $signature = 'stocks:update-prices';
    protected $description = 'Update stock prices from API';
    
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        parent::__construct();
        $this->stockService = $stockService;
    }

    public function handle()
    {
        $this->info('Updating stock prices...');
        
        $updated = $this->stockService->batchUpdatePrices();
        
        $this->info("Updated {$updated} stock prices.");
        
        return 0;
    }
}