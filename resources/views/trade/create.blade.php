@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Trade {{ $stock->name }} ({{ $stock->symbol }})</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>Current Price</h6>
                                <h3 class="mb-0">${{ number_format($stock->current_price, 2) }}</h3>
                                <span class="{{ $stock->change >= 0 ? 'positive-change' : 'negative-change' }}">
                                    ${{ number_format($stock->change, 2) }} ({{ number_format($stock->change_percent, 2) }}%)
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>Your Balance</h6>
                                <h3 class="mb-0">${{ number_format(Auth::user()->balance, 2) }}</h3>
                                @if($ownedQuantity > 0)
                                    <small>You own {{ $ownedQuantity }} shares</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('trade.execute', $stock) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Action</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="action" id="actionBuy" value="buy" checked>
                                <label class="form-check-label" for="actionBuy">Buy</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="action" id="actionSell" value="sell" {{ $ownedQuantity == 0 ? 'disabled' : '' }}>
                                <label class="form-check-label" for="actionSell">Sell</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Order Type</label>
                        <select class="form-select" name="order_type">
                            <option value="market" selected>Market Order</option>
                            <option value="limit">Limit Order</option>
                        </select>
                    </div>

                    <div class="mb-3" id="limitPriceField" style="display: none;">
                        <label for="limit_price" class="form-label">Limit Price</label>
                        <input type="number" class="form-control" id="limit_price" name="limit_price" min="0" step="0.01">
                    </div>

                    <div class="mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h6>Order Summary</h6>
                                <div id="orderSummary">
                                    <p>Estimated cost: <span id="estimatedCost">${{ number_format($stock->current_price, 2) }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const actionRadios = document.querySelectorAll('input[name="action"]');
        const quantityInput = document.getElementById('quantity');
        const orderTypeSelect = document.querySelector('select[name="order_type"]');
        const limitPriceField = document.getElementById('limitPriceField');
        const estimatedCostElement = document.getElementById('estimatedCost');
        const currentPrice = {{ $stock->current_price }};
        
        // Toggle limit price field based on order type
        orderTypeSelect.addEventListener('change', function() {
            if (this.value === 'limit') {
                limitPriceField.style.display = 'block';
            } else {
                limitPriceField.style.display = 'none';
            }
            updateOrderSummary();
        });
        
        // Update order summary when quantity changes
        quantityInput.addEventListener('input', updateOrderSummary);
        
        // Update order summary when action changes
        actionRadios.forEach(radio => {
            radio.addEventListener('change', updateOrderSummary);
        });
        
        function updateOrderSummary() {
            const action = document.querySelector('input[name="action"]:checked').value;
            const quantity = parseInt(quantityInput.value) || 0;
            const price = currentPrice;
            
            if (action === 'buy') {
                const totalCost = quantity * price;
                estimatedCostElement.textContent = '$' + totalCost.toFixed(2);
            } else {
                const totalValue = quantity * price;
                estimatedCostElement.textContent = 'You will receive: $' + totalValue.toFixed(2);
            }
        }
        
        // Initialize order summary
        updateOrderSummary();
    });
</script>
@endsection