<?php

namespace App\Http\Controllers;

use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    public function index()
    {
        $news = $this->newsService->getLatestNews(20);
        return view('news.index', compact('news'));
    }

    public function refresh()
    {
        $result = $this->newsService->fetchMarketNews();
        
        if ($result) {
            return redirect()->route('news.index')->with('success', 'News refreshed successfully!');
        }
        
        return redirect()->route('news.index')->with('error', 'Failed to refresh news. Please try again later.');
    }
}