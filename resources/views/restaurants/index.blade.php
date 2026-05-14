@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-0">Discover <span class="text-accent">Restaurants</span></h2>
            <p class="text-secondary">Finding the best food in {{ session('city', 'your area') }}</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('restaurants.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control glass text-white" placeholder="Search by name or city...">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3 mb-4">
            <div class="card glass p-3">
                <h5 class="mb-3">Filters</h5>
                <form action="{{ route('restaurants.index') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">City</label>
                        <select name="city" class="form-select glass text-white small" onchange="this.form.submit()">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ (request('city') == $city || session('city') == $city) ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <hr class="border-secondary">

                <div class="mb-3">
                    <label class="form-label small text-secondary">QR Scanner</label>
                    <a href="{{ route('qr.scanner') }}" class="btn btn-outline-info btn-sm w-100">
                        <i class="bi bi-qr-code-scan"></i> Scan Table QR
                    </a>
                </div>
            </div>
        </div>

        <!-- Restaurant Grid -->
        <div class="col-md-9">
            <div class="row">
                @forelse($restaurants as $restaurant)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="position-relative">
                                <img src="{{ $restaurant->image }}" class="card-img-top" alt="{{ $restaurant->name }}" style="height: 180px; object-fit: cover;">
                                <div class="position-absolute top-0 end-0 p-2">
                                    <form action="{{ route('favorites.toggle', $restaurant->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-dark btn-sm rounded-circle opacity-75">
                                            <i class="bi bi-heart"></i>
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
                        <i class="bi bi-search fs-1 text-secondary"></i>
                        <p class="mt-3">No restaurants found. Try a different search or city.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $restaurants->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
