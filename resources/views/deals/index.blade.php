@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="fw-bold">Trending <span class="text-accent">Deals</span></h1>
            <p class="text-secondary">The most popular dishes at the best prices!</p>
        </div>
    </div>

    <div class="row">
        @foreach($trendingItems as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="position-relative">
                        <img src="{{ $item->image }}" class="card-img-top" alt="{{ $item->name }}" style="height: 250px; object-fit: cover;">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-danger fs-6">TRENDING</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $item->name }}</h5>
                            <span class="text-accent fw-bold fs-4">${{ $item->price }}</span>
                        </div>
                        <p class="text-secondary small mb-1"><i class="bi bi-shop me-1"></i> {{ $item->restaurant->name }}</p>
                        <p class="card-text small text-secondary mb-3">{{ $item->description }}</p>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="food_item_id" value="{{ $item->id }}">
                            <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
