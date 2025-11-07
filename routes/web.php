<?php
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MpesaController;

// Landing page route
Route::get('/', function () {
    return view('welcome');
})->name('welcome');  // Changed from 'home' to 'welcome'

// Dashboard route
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Settings routes
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

// Authenticated routes group
Route::middleware(['auth'])->group(function () {
    // Home route for authenticated users
    Route::get('/home', [HomeController::class, 'index'])->name('home');  // Kept as 'home'
    
    // Stocks routes
    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('/stocks/search', [StockController::class, 'search'])->name('stocks.search');
    Route::get('/stocks/{stock}', [StockController::class, 'show'])->name('stocks.show');
    Route::post('/stocks/{stock}/watchlist', [StockController::class, 'addToWatchlist'])->name('stocks.watchlist.add');
    Route::delete('/stocks/{stock}/watchlist', [StockController::class, 'removeFromWatchlist'])->name('stocks.watchlist.remove');
    
    // Trade routes
    Route::get('/trade/{stock}', [TradeController::class, 'create'])->name('trade.create');
    Route::post('/trade/{stock}', [TradeController::class, 'execute'])->name('trade.execute');
    
    // Portfolio routes
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/portfolio/transactions', [PortfolioController::class, 'transactions'])->name('portfolio.transactions');
    
    // News routes
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::post('/news/refresh', [NewsController::class, 'refresh'])->name('news.refresh');
});

Route::get('/test-upload', function () {
    $user = \App\Models\User::first();
    return view('test-upload', compact('user'));
});

Route::post('/test-upload', function (\Illuminate\Http\Request $request) {
    $user = \App\Models\User::first();
    
    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->profile_photo = $path;
        $user->save();
        
        return redirect()->back()->with('success', 'File uploaded: ' . $path);
    }
    
    return redirect()->back()->with('error', 'No file uploaded');
});
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');
Route::post('/mpesa/callback', [\App\Http\Controllers\MpesaController::class, 'callback'])->name('mpesa.callback');
