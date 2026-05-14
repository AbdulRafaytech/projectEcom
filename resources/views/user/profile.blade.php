@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card glass p-4 mb-4 text-center">
                <div class="mb-3">
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                        <i class="bi bi-person text-white" style="font-size: 50px;"></i>
                    </div>
                </div>
                <h4 class="fw-bold">{{ $user->name }}</h4>
                <p class="text-secondary small">{{ $user->email }}</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-warning btn-sm">Order History</a>
                    <a href="{{ route('favorites') }}" class="btn btn-outline-info btn-sm">My Favorites</a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card glass p-4 mb-4">
                <h5 class="fw-bold mb-4">Profile Settings</h5>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-secondary">Full Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-control glass text-white border-secondary" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-secondary">City</label>
                            <input type="text" name="city" value="{{ $user->city }}" class="form-control glass text-white border-secondary">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">Phone Number</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" class="form-control glass text-white border-secondary">
                    </div>
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </form>
            </div>

            <div class="card glass p-4">
                <h5 class="fw-bold mb-4">Recent Orders</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="small text-secondary">Order ID</th>
                                <th class="small text-secondary">Date</th>
                                <th class="small text-secondary">Total</th>
                                <th class="small text-secondary">Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr class="align-middle">
                                    <td class="small">#ORD-{{ $order->id }}</td>
                                    <td class="small">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="small fw-bold">${{ $order->total_amount }}</td>
                                    <td class="small">
                                        <span class="badge {{ $order->status == 'delivered' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-light btn-sm"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary">No recent orders.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
