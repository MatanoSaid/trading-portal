<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NewsService;

class UpdateMarketNews extends Command
{
    protected $signature = 'news:update';
    protected $description = 'Update market news from API';
    
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        parent::__construct();
        $this->newsService = $newsService;
    }

    public function handle()
    {
        $this->info('Updating market news...');
        
        $result = $this->newsService->fetchMarketNews();
        
        if ($result) {
            $this->info('Market news updated successfully.');
        } else {
            $this->error('Failed to update market news.');
        }
        
        return 0;
    }
}