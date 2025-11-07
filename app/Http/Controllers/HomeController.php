<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Services\NewsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->middleware('auth');
        $this->newsService = $newsService;
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get popular stocks
        $stocks = Stock::orderBy('volume', 'desc')->take(10)->get();
        
        // Get latest news
        $news = $this->newsService->getLatestNews(5);
        
        // Get portfolio summary
        $portfolioItems = [];
        $portfolioValue = 0;
        
        if ($user->portfolio) {
            $portfolioItems = $user->portfolio()->with('stock')->take(5)->get();
            
            foreach ($portfolioItems as $item) {
                $portfolioValue += $item->quantity * $item->stock->current_price;
            }
        }
        
        return view('home', compact('user', 'stocks', 'news', 'portfolioItems', 'portfolioValue'));
    }
}