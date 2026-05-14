@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">My <span class="text-accent">Favorites</span></h2>

    <div class="row">
        @forelse($favorites as $favorite)
            @php $restaurant = $favorite->restaurant; @endphp
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="position-relative">
                        <img src="{{ $restaurant->image }}" class="card-img-top" alt="{{ $restaurant->name }}" style="height: 180px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 p-2">
                            <form action="{{ route('favorites.toggle', $restaurant->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm rounded-circle">
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title h6 mb-1">{{ $restaurant->name }}</h5>
                        <p class="text-secondary small mb-2"><i class="bi bi-geo-alt-fill text-accent"></i> {{ $restaurant->city }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-star-fill text-accent small"></i>
                                <span class="small fw-bold">{{ $restaurant->rating }}</span>
                            </div>
                            <a href="{{ route('restaurants.show', $restaurant->id) }}" class="btn btn-outline-warning btn-sm">Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-heart fs-1 text-secondary"></i>
                <p class="mt-3">You haven't added any favorites yet.</p>
                <a href="{{ route('restaurants.index') }}" class="btn btn-primary">Discover Restaurants</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
