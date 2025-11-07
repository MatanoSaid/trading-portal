@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>Stocks Market</h2>
    </div>
    <div class="col-md-6">
        <form action="{{ route('stocks.search') }}" method="GET">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Search stocks..." value="{{ request('query') }}">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Symbol</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Change</th>
                        <th>Change %</th>
                        <th>Volume</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stocks as $stock)
                    <tr>
                        <td>
                            <a href="{{ route('stocks.show', $stock) }}" class="text-decoration-none fw-bold">
                                {{ $stock->symbol }}
                            </a>
                        </td>
                        <td>{{ $stock->name }}</td>
                        <td class="fw-bold">${{ number_format($stock->current_price, 2) }}</td>
                        <td class="{{ $stock->change >= 0 ? 'positive-change' : 'negative-change' }}">
                            ${{ number_format($stock->change, 2) }}
                        </td>
                        <td class="{{ $stock->change >= 0 ? 'positive-change' : 'negative-change' }}">
                            {{ number_format($stock->change_percent, 2) }}%
                        </td>
                        <td>{{ number_format($stock->volume) }}</td>
                        <td>
                            <a href="{{ route('trade.create', $stock) }}" class="btn btn-sm btn-primary">Trade</a>
                            <a href="{{ route('stocks.show', $stock) }}" class="btn btn-sm btn-outline-secondary">Details</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($stocks->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $stocks->links() }}
        </div>
        @endif
    </div>
</div>
@endsection