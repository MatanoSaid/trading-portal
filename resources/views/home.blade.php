@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>Dashboard</h2>
    </div>
    <div class="col-md-4 text-end">
        <div class="card bg-light">
            <div class="card-body py-2">
                <small class="text-muted">Account Balance:</small>
                <h4 class="mb-0">${{ number_format($user->balance, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Portfolio Summary -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Portfolio Summary</h5>
                <span class="badge bg-primary">Value: ${{ number_format($portfolioValue, 2) }}</span>
            </div>
            <div class="card-body">
                @if($portfolioItems->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Symbol</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($portfolioItems as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('stocks.show', $item->stock) }}" class="text-decoration-none">
                                            {{ $item->stock->symbol }}
                                        </a>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->stock->current_price, 2) }}</td>
                                    <td>${{ number_format($item->quantity * $item->stock->current_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-2">
                        <a href="{{ route('portfolio.index') }}" class="btn btn-sm btn-outline-primary">View Full Portfolio</a>
                    </div>
                @else
                    <p class="text-muted">You don't have any stocks in your portfolio yet.</p>
                    <a href="{{ route('stocks.index') }}" class="btn btn-primary">Browse Stocks</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Market News -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Market News</h5>
                <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($news->count() > 0)
                    @foreach($news->take(3) as $item)
                    <div class="mb-3 pb-3 border-bottom">
                        <h6 class="mb-1">{{ $item->title }}</h6>
                        <p class="small text-muted mb-1">{{ Str::limit($item->summary, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $item->source }} • {{ $item->published_at->diffForHumans() }}</small>
                            <a href="{{ $item->url }}" target="_blank" class="btn btn-sm btn-outline-secondary">Read</a>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted">No news available at the moment.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Popular Stocks -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Popular Stocks</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($stocks as $stock)
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card stock-card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('stocks.show', $stock) }}" class="text-decoration-none">
                                        {{ $stock->symbol }}
                                    </a>
                                </h5>
                                <h6 class="card-subtitle mb-2 text-muted">{{ Str::limit($stock->name, 20) }}</h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 mb-0">${{ number_format($stock->current_price, 2) }}</span>
                                    <span class="{{ $stock->change >= 0 ? 'positive-change' : 'negative-change' }}">
                                        <i class="bi bi-arrow-{{ $stock->change >= 0 ? 'up' : 'down' }}"></i>
                                        {{ number_format(abs($stock->change), 2) }} ({{ number_format(abs($stock->change_percent), 2) }}%)
                                    </span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('trade.create', $stock) }}" class="btn btn-sm btn-primary w-100">Trade</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('stocks.index') }}" class="btn btn-outline-primary">View All Stocks</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection