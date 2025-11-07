<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Transaction;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->middleware('auth');
        $this->stockService = $stockService;
    }

    public function index()
    {
        $user = Auth::user();
        $portfolio = Portfolio::with('stock')->where('user_id', $user->id)->get();
        
        $totalValue = 0;
        $totalInvested = 0;
        $totalGainLoss = 0;
        
        foreach ($portfolio as $item) {
            $quote = $this->stockService->getRealTimeQuote($item->stock->symbol);
            
            if ($quote) {
                $item->current_price = $quote['price'];
                $item->current_value = $quote['price'] * $item->quantity;
                $item->invested_value = $item->purchase_price * $item->quantity;
                $item->gain_loss = $item->current_value - $item->invested_value;
                $item->gain_loss_percent = ($item->invested_value > 0) ? 
                    ($item->gain_loss / $item->invested_value) * 100 : 0;
                
                $totalValue += $item->current_value;
                $totalInvested += $item->invested_value;
                $totalGainLoss += $item->gain_loss;
            }
        }
        
        $transactions = Transaction::with('stock')
            ->where('user_id', $user->id)
            ->orderBy('transaction_date', 'desc')
            ->take(10)
            ->get();
        
        return view('portfolio.index', compact('portfolio', 'transactions', 'totalValue', 'totalInvested', 'totalGainLoss'));
    }

    public function transactions()
    {
        $user = Auth::user();
        $transactions = Transaction::with('stock')
            ->where('user_id', $user->id)
            ->orderBy('transaction_date', 'desc')
            ->paginate(20);
        
        return view('portfolio.transactions', compact('transactions'));
    }
}