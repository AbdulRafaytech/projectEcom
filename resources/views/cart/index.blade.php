@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">Your <span class="text-accent">Cart</span></h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card glass">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark mb-0 align-middle">
                            <thead class="table-active">
                                <tr>
                                    <th class="ps-4">Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cart as $id => $details)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center py-2">
                                                <img src="{{ $details['image'] }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold">{{ $details['name'] }}</div>
                                                    <div class="small text-secondary">{{ $details['restaurant'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ $details['price'] }}</td>
                                        <td>
                                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center" style="width: 100px;">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control form-control-sm glass text-white" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="fw-bold">${{ $details['price'] * $details['quantity'] }}</td>
                                        <td class="text-end pe-4">
                                            <form action="{{ route('cart.remove') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" class="btn btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <p class="text-secondary mb-3">Your cart is empty.</p>
                                            <a href="{{ route('restaurants.index') }}" class="btn btn-primary">Browse Restaurants</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if(count($cart) > 0)
            <div class="col-md-4">
                <div class="card glass p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <span>${{ $total }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Delivery Fee</span>
                        <span class="text-success">FREE</span>
                    </div>
                    <hr class="border-secondary">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5 text-accent">${{ $total }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-2 fw-bold">Proceed to Checkout</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
