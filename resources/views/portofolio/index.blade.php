@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>My Portfolio</h2>
    </div>
    <div class="col-md-4 text-end">
        <div class="card bg-light">
            <div class="card-body py-2">
                <small class="text-muted">Account Balance:</small>
                <h4 class="mb-0">${{ number_format(Auth::user()->balance, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Portfolio Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Total Value</h6>
                <h3 class="card-text">${{ number_format($totalValue, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-title">Total Invested</h6>
                <h3 class="card-text">${{ number_format($totalInvested, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card {{ $totalGainLoss >= 0 ? 'bg-primary' : 'bg-danger' }} text-white">
            <div class="card-body">
                <h6 class="card-title">Total Gain/Loss</h6>
                <h3 class="card-text">${{ number_format($totalGainLoss, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Portfolio Holdings -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Your Holdings</h5>
    </div>
    <div class="card-body">
        @if($portfolio->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover portfolio-table">
                    <thead>
                        <tr>
                            <th>Symbol</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Avg. Price</th>
                            <th>Current Price</th>
                            <th>Invested</th>
                            <th>Current Value</th>
                            <th>Gain/Loss</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($portfolio as $item)
                        <tr>
                            <td>
                                <a href="{{ route('stocks.show', $item->stock) }}" class="fw-bold text-decoration-none">
                                    {{ $item->stock->symbol }}
                                </a>
                            </td>
                            <td>{{ Str::limit($item->stock->name, 20) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->purchase_price, 2) }}</td>
                            <td>${{ number_format($item->current_price, 2) }}</td>
                            <td>${{ number_format($item->invested_value, 2) }}</td>
                            <td>${{ number_format($item->current_value, 2) }}</td>
                            <td class="{{ $item->gain_loss >= 0 ? 'positive-change' : 'negative-change' }}">
                                ${{ number_format($item->gain_loss, 2) }} ({{ number_format($item->gain_loss_percent, 2) }}%)
                            </td>
                            <td>
                                <a href="{{ route('trade.create', $item->stock) }}" class="btn btn-sm btn-primary">Trade</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="lead text-muted">You don't have any holdings yet.</p>
                <a href="{{ route('stocks.index') }}" class="btn btn-primary">Browse Stocks</a>
            </div>
        @endif
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Transactions</h5>
        <a href="{{ route('portfolio.transactions') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body">
        @if($transactions->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Symbol</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->transaction_date->format('M d, Y H:i') }}</td>
                            <td>{{ $transaction->stock->symbol }}</td>
                            <td>
                                <span class="badge bg-{{ $transaction->type === 'buy' ? 'success' : 'danger' }}">
                                    {{ strtoupper($transaction->type) }}
                                </span>
                            </td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>${{ number_format($transaction->price, 2) }}</td>
                            <td class="{{ $transaction->type === 'buy' ? 'text-danger' : 'text-success' }}">
                                {{ $transaction->type === 'buy' ? '-' : '+' }}${{ number_format(abs($transaction->total), 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">No transactions yet.</p>
        @endif
    </div>
</div>
@endsection