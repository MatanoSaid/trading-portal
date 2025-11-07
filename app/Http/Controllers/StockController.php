<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Watchlist;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->middleware('auth');
        $this->stockService = $stockService;
    }

    public function index()
    {
        $stocks = Stock::orderBy('symbol')->get();
        return view('stocks.index', compact('stocks'));
    }

    public function show(Stock $stock)
    {
        // Update the stock price before showing
        $this->stockService->updateStockPrice($stock);
        
        $inWatchlist = false;
        if (Auth::check()) {
            $inWatchlist = Watchlist::where('user_id', Auth::id())
                ->where('stock_id', $stock->id)
                ->exists();
        }
        
        return view('stocks.show', compact('stock', 'inWatchlist'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        
        if (empty($query)) {
            return redirect()->route('stocks.index');
        }
        
        $results = $this->stockService->searchStocks($query);
        
        return view('stocks.search', compact('results', 'query'));
    }

    public function addToWatchlist(Stock $stock)
    {
        Watchlist::create([
            'user_id' => Auth::id(),
            'stock_id' => $stock->id
        ]);
        
        return redirect()->back()->with('success', 'Stock added to watchlist');
    }

    public function removeFromWatchlist(Stock $stock)
    {
        Watchlist::where('user_id', Auth::id())
            ->where('stock_id', $stock->id)
            ->delete();
            
        return redirect()->back()->with('success', 'Stock removed from watchlist');
    }
}