@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card glass mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold mb-1">Order <span class="text-accent">#ORD-{{ $order->id }}</span></h3>
                            <p class="text-secondary small mb-0">Placed on {{ $order->created_at->format('M d, Y \a\t H:i') }}</p>
                        </div>
                        <span class="badge bg-primary fs-6">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    </div>

                    <!-- Simulated Progress Bar -->
                    <div class="position-relative mb-5 py-4">
                        <div class="progress" style="height: 4px;">
                            @php
                                $progress = ['pending' => 10, 'preparing' => 40, 'out_for_delivery' => 75, 'delivered' => 100][$order->status] ?? 0;
                            @endphp
                            <div class="progress-bar bg-accent" role="progressbar" style="width: {{ $progress }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between position-absolute w-100 top-50 translate-middle-y">
                            <div class="bg-{{ $progress >= 10 ? 'accent' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                <i class="bi bi-check2 text-dark small"></i>
                            </div>
                            <div class="bg-{{ $progress >= 40 ? 'accent' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                <i class="bi bi-fire text-dark small"></i>
                            </div>
                            <div class="bg-{{ $progress >= 75 ? 'accent' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                <i class="bi bi-truck text-dark small"></i>
                            </div>
                            <div class="bg-{{ $progress >= 100 ? 'accent' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                <i class="bi bi-house-door text-dark small"></i>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-3 small text-secondary">
                            <span>Placed</span>
                            <span>Preparing</span>
                            <span>On the Way</span>
                            <span>Delivered</span>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3">Order Items</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-borderless">
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->foodItem->image }}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold small">{{ $item->foodItem->name }}</div>
                                                    <div class="text-secondary small">{{ $item->foodItem->restaurant->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end small">{{ $item->quantity }}x</td>
                                        <td class="text-end fw-bold small">${{ $item->price * $item->quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-top border-secondary">
                                <tr>
                                    <td colspan="2" class="pt-3">Total Paid</td>
                                    <td class="text-end pt-3 fw-bold fs-5 text-accent">${{ $order->total_amount }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass mb-4 overflow-hidden">
                <div class="card-header bg-accent text-dark fw-bold border-0">Live Tracking</div>
                <div class="card-body p-0 position-relative" style="height: 300px;">
                    <!-- Simulated Map -->
                    <div class="w-100 h-100 bg-dark d-flex align-items-center justify-content-center" id="mock-map">
                        <div class="position-relative w-100 h-100" style="background: url('https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fG1hcHxlbnwwfHwwfHx8MA%3D%3D'); background-size: cover; background-position: center; opacity: 0.4;">
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <i class="bi bi-geo-alt-fill text-danger fs-1 animate-bounce"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-secondary me-3" style="width: 40px; height: 40px;"></div>
                        <div>
                            <div class="fw-bold small">Courier: John Doe</div>
                            <div class="text-secondary small">Delivery in 15-20 mins</div>
                        </div>
                        <button class="btn btn-outline-info btn-sm ms-auto"><i class="bi bi-telephone"></i></button>
                    </div>
                </div>
            </div>

            @if($order->status == 'delivered')
                <div class="card glass p-4">
                    <h5 class="fw-bold mb-3">Rate your order</h5>
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="restaurant_id" value="{{ $order->items->first()->foodItem->restaurant_id }}">
                        <div class="mb-3">
                            <div class="d-flex gap-2 text-accent fs-4 mb-2">
                                <i class="bi bi-star"></i>
                                <i class="bi bi-star"></i>
                                <i class="bi bi-star"></i>
                                <i class="bi bi-star"></i>
                                <i class="bi bi-star"></i>
                            </div>
                            <textarea name="comment" class="form-control glass text-white border-secondary small" rows="2" placeholder="Leave a feedback..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Submit Review</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.animate-bounce {
    animation: bounce 2s infinite;
}
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
    40% {transform: translateY(-20px);}
    60% {transform: translateY(-10px);}
}
</style>
@endsection
