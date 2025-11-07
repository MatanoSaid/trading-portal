@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>{{ $stock->name }} ({{ $stock->symbol }})</h2>
    </div>
    <div class="col-md-4 text-end">
        @if($inWatchlist)
            <form action="{{ route('stocks.watchlist.remove', $stock) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-star-fill"></i> Remove from Watchlist
                </button>
            </form>
        @else
            <form action="{{ route('stocks.watchlist.add', $stock) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-star"></i> Add to Watchlist
                </button>
            </form>
        @endif
        <a href="{{ route('trade.create', $stock) }}" class="btn btn-primary">Trade This Stock</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Stock Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Symbol</th>
                                <td>{{ $stock->symbol }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $stock->name }}</td>
                            </tr>
                            <tr>
                                <th>Current Price</th>
                                <td class="fw-bold">${{ number_format($stock->current_price, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Previous Close</th>
                                <td>${{ number_format($stock->previous_close, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Change</th>
                                <td class="{{ $stock->change >= 0 ? 'positive-change' : 'negative-change' }}">
                                    ${{ number_format($stock->change, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <th>Change %</th>
                                <td class="{{ $stock->change >= 0 ? 'positive-change' : 'negative-change' }}">
                                    {{ number_format($stock->change_percent, 2) }}%
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('trade.create', $stock) }}" class="btn btn-primary w-100 mb-2">Trade This Stock</a>
                
                @if($inWatchlist)
                    <form action="{{ route('stocks.watchlist.remove', $stock) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-star-fill"></i> Remove from Watchlist
                        </button>
                    </form>
                @else
                    <form action="{{ route('stocks.watchlist.add', $stock) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-star"></i> Add to Watchlist
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Price History Chart (placeholder) -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Price History</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Price history chart would be implemented here with a charting library like Chart.js or TradingView.
        </div>
    </div>
</div>
@endsection