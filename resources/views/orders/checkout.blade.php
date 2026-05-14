@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">Checkout</h2>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="card glass p-4 mb-4">
                    <h5 class="fw-bold mb-4">Delivery Information</h5>
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Delivery Address</label>
                        <textarea name="delivery_address" class="form-control glass text-white border-secondary" rows="3" required>{{ Auth::user()->city }}</textarea>
                    </div>
                </div>

                <div class="card glass p-4 mb-4">
                    <h5 class="fw-bold mb-4">Payment Method</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" value="card" id="card" checked>
                        <label class="form-check-label" for="card">
                            <i class="bi bi-credit-card me-2"></i> Credit / Debit Card
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="cash" id="cash">
                        <label class="form-check-label" for="cash">
                            <i class="bi bi-cash me-2"></i> Cash on Delivery
                        </label>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card glass p-4">
                    <h5 class="fw-bold mb-4">Your Order</h5>
                    @foreach($cart as $id => $details)
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-secondary">{{ $details['quantity'] }}x {{ $details['name'] }}</span>
                            <span>${{ $details['price'] * $details['quantity'] }}</span>
                        </div>
                    @endforeach
                    <hr class="border-secondary">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-accent">${{ $total }}</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
