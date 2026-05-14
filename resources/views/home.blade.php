@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="p-5 mb-4 rounded-3 glass overflow-hidden position-relative">
        <div class="container-fluid py-5 position-relative" style="z-index: 2;">
            <h1 class="display-5 fw-bold text-accent">Hungry? We got you.</h1>
            <p class="col-md-8 fs-4">Order your favorite food from the best restaurants in town with just a few clicks.</p>
            <div class="d-flex gap-2">
                <form action="{{ route('restaurants.index') }}" method="GET" class="d-flex gap-2 col-md-6">
                    <input type="text" name="search" class="form-control form-control-lg glass text-white" placeholder="Search for food or restaurants...">
                    <button class="btn btn-primary btn-lg px-4" type="submit">Search</button>
                </form>
            </div>
            <div class="mt-4 d-flex align-items-center">
                <i class="bi bi-geo-alt-fill text-accent me-2"></i>
                <span>Current City: <strong id="current-city">{{ session('city', 'Select City') }}</strong></span>
                <button class="btn btn-link text-accent btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#locationModal">Change</button>
            </div>
        </div>
        <div class="position-absolute top-50 end-0 translate-middle-y me-5 d-none d-lg-block opacity-25">
            <i class="bi bi-fire text-accent" style="font-size: 200px;"></i>
        </div>
    </div>

    <!-- Trending Deals -->
    <div class="row mt-5">
        <div class="col-12 d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Trending <span class="text-accent">Deals</span></h2>
            <a href="#" class="text-accent text-decoration-none">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        @foreach($trendingItems as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ $item->image }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $item->name }}</h5>
                            <span class="badge bg-danger">HOT</span>
                        </div>
                        <p class="text-secondary small">{{ $item->restaurant->name }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-4 fw-bold text-accent">${{ $item->price }}</span>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="food_item_id" value="{{ $item->id }}">
                                <button type="submit" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-plus-lg"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Top Restaurants -->
    <div class="row mt-5">
        <div class="col-12 mb-4">
            <h2 class="fw-bold">Top <span class="text-accent">Restaurants</span></h2>
        </div>
        @foreach($topRestaurants as $restaurant)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ $restaurant->image }}" class="card-img-top" alt="{{ $restaurant->name }}" style="height: 150px; object-fit: cover;">
                    <div class="card-body p-3">
                        <h6 class="card-title mb-1">{{ $restaurant->name }}</h6>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-star-fill text-accent me-1 small"></i>
                            <span class="small">{{ $restaurant->rating }}</span>
                            <span class="text-secondary ms-2 small">• {{ $restaurant->city }}</span>
                        </div>
                        <a href="{{ route('restaurants.show', $restaurant->id) }}" class="btn btn-primary btn-sm w-100">Explore Menu</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Location Modal -->
<div class="modal fade" id="locationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">Select Your Location</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('location.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <select name="city" class="form-select glass text-white">
                            <option value="New York">New York</option>
                            <option value="Los Angeles">Los Angeles</option>
                            <option value="Chicago">Chicago</option>
                            <option value="Miami">Miami</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-outline-info w-100 mb-3" onclick="simulateGPS()">
                        <i class="bi bi-crosshair"></i> Use My Current Location (Mock GPS)
                    </button>
                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function simulateGPS() {
    const cities = ['New York', 'Los Angeles', 'Chicago', 'Miami'];
    const randomCity = cities[Math.floor(Math.random() * cities.length)];
    document.querySelector('select[name="city"]').value = randomCity;
    alert('Mock GPS: Located in ' + randomCity);
}
</script>
@endsection
