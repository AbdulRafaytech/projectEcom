@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">My <span class="text-accent">Orders</span></h2>

    <div class="card glass">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0">
                <thead class="table-active">
                    <tr>
                        <th class="ps-4">Order ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="align-middle">
                            <td class="ps-4 fw-bold text-accent">#ORD-{{ $order->id }}</td>
                            <td class="small">{{ $order->created_at->format('M d, Y H:i') }}</td>
                            <td class="fw-bold">${{ $order->total_amount }}</td>
                            <td class="small">{{ strtoupper($order->payment_method) }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'bg-secondary',
                                        'preparing' => 'bg-info',
                                        'out_for_delivery' => 'bg-warning text-dark',
                                        'delivered' => 'bg-success'
                                    ][$order->status] ?? 'bg-primary';
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-light btn-sm">Track Order</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <p class="text-secondary">No orders found.</p>
                                <a href="{{ route('restaurants.index') }}" class="btn btn-primary btn-sm">Order Now</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
