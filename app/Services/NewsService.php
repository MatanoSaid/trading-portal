<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\News;
use Illuminate\Support\Facades\Log;

class NewsService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.news_api.key');
    }

    public function fetchMarketNews()
    {
        try {
            // Using NewsAPI (you might need to use a different service)
            $response = Http::get('https://newsapi.org/v2/everything', [
                'q' => 'stock market OR investing OR economy',
                'language' => 'en',
                'sortBy' => 'publishedAt',
                'pageSize' => 20,
                'apiKey' => $this->apiKey
            ]);

            $data = $response->json();
            
            if (isset($data['articles'])) {
                foreach ($data['articles'] as $article) {
                    News::updateOrCreate(
                        ['url' => $article['url']],
                        [
                            'title' => $article['title'],
                            'summary' => $article['description'] ?? substr($article['content'], 0, 200),
                            'source' => $article['source']['name'],
                            'image_url' => $article['urlToImage'],
                            'published_at' => $article['publishedAt']
                        ]
                    );
                }
                
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            Log::error('Error fetching news: ' . $e->getMessage());
            return false;
        }
    }

    public function getLatestNews($limit = 10)
    {
        return News::orderBy('published_at', 'desc')->take($limit)->get();
    }
}