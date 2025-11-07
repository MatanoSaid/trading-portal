<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Stock;
use Illuminate\Support\Facades\Log;

class StockService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.alpha_vantage.key');
    }

    /**
     * Fetch real-time quote from Alpha Vantage
     */
    public function getRealTimeQuote(string $symbol): ?array
    {
        try {
            $response = Http::get('https://www.alphavantage.co/query', [
                'function' => 'GLOBAL_QUOTE',
                'symbol' => $symbol,
                'apikey' => $this->apiKey
            ]);

            $data = $response->json();

            if (isset($data['Global Quote']) && !empty($data['Global Quote'])) {
                $quote = $data['Global Quote'];
                
                return [
                    'symbol' => $symbol,
                    'price' => floatval($quote['05. price']),
                    'change' => floatval($quote['09. change']),
                    'change_percent' => floatval(str_replace('%', '', $quote['10. change percent'])),
                    'volume' => intval($quote['06. volume']),
                    'previous_close' => floatval($quote['08. previous close'])
                ];
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error fetching stock quote: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Update a single stock price and calculate change automatically
     */
    public function updateStockPrice(Stock $stock): bool
    {
        $quote = $this->getRealTimeQuote($stock->symbol);

        if ($quote) {
            $stock->updatePriceValues(
                $quote['price'],
                $quote['volume']
            );
            return true;
        }

        return false;
    }

    /**
     * Search stocks by keyword
     */
    public function searchStocks(string $keywords)
    {
        try {
            $response = Http::get('https://www.alphavantage.co/query', [
                'function' => 'SYMBOL_SEARCH',
                'keywords' => $keywords,
                'apikey' => $this->apiKey
            ]);

            $data = $response->json();

            if (isset($data['bestMatches'])) {
                return collect($data['bestMatches'])->map(function ($match) {
                    return [
                        'symbol' => $match['1. symbol'],
                        'name' => $match['2. name'],
                        'type' => $match['3. type'],
                        'region' => $match['4. region'],
                        'currency' => $match['8. currency']
                    ];
                });
            }

            return collect([]);
        } catch (\Exception $e) {
            Log::error('Error searching stocks: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Batch update all stock prices automatically
     */
    public function batchUpdatePrices(): int
    {
        $stocks = Stock::all();
        $updated = 0;

        foreach ($stocks as $stock) {
            if ($this->updateStockPrice($stock)) {
                $updated++;
            }
            // Respect Alpha Vantage API limit (5 requests per minute)
            usleep(12_000_000); // 12 seconds delay
        }

        return $updated;
    }
}
