<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Portfolio;
use App\Models\Transaction;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TradeController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->middleware('auth');
        $this->stockService = $stockService;
    }

    public function create(Stock $stock)
    {
        $this->stockService->updateStockPrice($stock);
        
        $user = Auth::user();
        $portfolioItem = Portfolio::where('user_id', $user->id)
            ->where('stock_id', $stock->id)
            ->first();
            
        $ownedQuantity = $portfolioItem ? $portfolioItem->quantity : 0;
        
        return view('trade.create', compact('stock', 'ownedQuantity'));
    }

    public function execute(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'action' => 'required|in:buy,sell',
            'quantity' => 'required|integer|min:1',
            'order_type' => 'required|in:market,limit',
            'limit_price' => 'nullable|numeric|min:0'
        ]);

        $user = Auth::user();
        
        // Get real-time price
        $quote = $this->stockService->getRealTimeQuote($stock->symbol);
        
        if (!$quote) {
            return back()->with('error', 'Unable to get current stock price. Please try again.');
        }
        
        $currentPrice = $quote['price'];
        $totalCost = $currentPrice * $validated['quantity'];
        
        if ($validated['action'] === 'buy') {
            if ($user->balance < $totalCost) {
                return back()->with('error', 'Insufficient funds. You need $' . number_format($totalCost, 2) . ' but only have $' . number_format($user->balance, 2));
            }
            
            // Deduct funds and add to portfolio
            $user->decrement('balance', $totalCost);
            
            $portfolioItem = Portfolio::where('user_id', $user->id)
                ->where('stock_id', $stock->id)
                ->first();
                
            if ($portfolioItem) {
                $newQuantity = $portfolioItem->quantity + $validated['quantity'];
                $averagePrice = (($portfolioItem->purchase_price * $portfolioItem->quantity) + $totalCost) / $newQuantity;
                
                $portfolioItem->update([
                    'quantity' => $newQuantity,
                    'purchase_price' => $averagePrice
                ]);
            } else {
                Portfolio::create([
                    'user_id' => $user->id,
                    'stock_id' => $stock->id,
                    'quantity' => $validated['quantity'],
                    'purchase_price' => $currentPrice,
                    'purchase_date' => now()
                ]);
            }
            
        } else {
            $portfolioItem = Portfolio::where('user_id', $user->id)
                ->where('stock_id', $stock->id)
                ->first();
                
            if (!$portfolioItem || $portfolioItem->quantity < $validated['quantity']) {
                return back()->with('error', 'Not enough stocks to sell. You only have ' . ($portfolioItem->quantity ?? 0) . ' shares.');
            }
            
            $totalValue = $currentPrice * $validated['quantity'];
            
            // Add funds and update portfolio
            $user->increment('balance', $totalValue);
            
            if ($portfolioItem->quantity === $validated['quantity']) {
                $portfolioItem->delete();
            } else {
                $portfolioItem->decrement('quantity', $validated['quantity']);
            }
        }
        
        // Record transaction
        Transaction::create([
            'user_id' => $user->id,
            'stock_id' => $stock->id,
            'type' => $validated['action'],
            'quantity' => $validated['quantity'],
            'price' => $currentPrice,
            'total' => $validated['action'] === 'buy' ? -$totalCost : $totalValue,
            'transaction_date' => now()
        ]);
        
        return redirect()->route('portfolio.index')->with('success', 'Trade executed successfully!');
    }
}