@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card glass border-0 overflow-hidden" style="height: 300px;">
                <img src="{{ $restaurant->image }}" class="w-100 h-100" style="object-fit: cover; opacity: 0.6;">
                <div class="card-img-overlay d-flex flex-column justify-content-end p-5">
                    <h1 class="display-4 fw-bold">{{ $restaurant->name }}</h1>
                    <p class="fs-5 mb-0"><i class="bi bi-geo-alt-fill text-accent"></i> {{ $restaurant->address }}, {{ $restaurant->city }}</p>
                    <div class="mt-2">
                        <i class="bi bi-star-fill text-accent"></i>
                        <span class="fw-bold">{{ $restaurant->rating }}</span> ({{ $restaurant->reviews->count() }} reviews)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Categories/Navigation -->
        <div class="col-md-3">
            <div class="card glass p-3 sticky-top" style="top: 100px;">
                <h5 class="mb-3">Menu</h5>
                <div class="list-group list-group-flush mb-4">
                    @foreach($categories as $category)
                        <a href="#cat-{{ $category->id }}" class="list-group-item list-group-item-action bg-transparent text-white border-secondary small py-2">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <h5 class="mb-3">Reviews</h5>
                <div class="mb-2">
                    <span class="fs-2 fw-bold">{{ $restaurant->rating }}</span><span class="text-secondary">/5</span>
                </div>
                <div class="d-flex text-accent mb-3">
                    @for($i=1; $i<=5; $i++)
                        <i class="bi bi-star{{ $i <= round($restaurant->rating) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <a href="#reviews" class="btn btn-outline-light btn-sm w-100">See All Reviews</a>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="col-md-9">
            @foreach($categories as $category)
                <div id="cat-{{ $category->id }}" class="mb-5">
                    <h3 class="fw-bold mb-4 border-bottom border-secondary pb-2">{{ $category->name }}</h3>
                    <div class="row">
                        @foreach($restaurant->foodItems->where('category_id', $category->id) as $item)
                            <div class="col-md-6 mb-4">
                                <div class="card glass h-100 flex-row overflow-hidden">
                                    <div style="width: 120px; height: 100%;">
                                        <img src="{{ $item->image }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="mb-1">{{ $item->name }}</h6>
                                            <span class="text-accent fw-bold">${{ $item->price }}</span>
                                        </div>
                                        <p class="text-secondary small mb-3">{{ Str::limit($item->description, 60) }}</p>
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="food_item_id" value="{{ $item->id }}">
                                            <button type="submit" class="btn btn-primary btn-sm px-3">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Reviews Section -->
            <div id="reviews" class="mt-5">
                <h3 class="fw-bold mb-4 border-bottom border-secondary pb-2">Customer Reviews</h3>
                @foreach($restaurant->reviews()->latest()->get() as $review)
                    <div class="card glass p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="fw-bold">{{ $review->user->name }}</div>
                            <div class="text-accent small">
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="small text-secondary mb-0">{{ $review->comment }}</p>
                        <div class="text-end small text-muted mt-2" style="font-size: 10px;">{{ $review->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach

                @auth
                    <div class="card glass p-4 mt-4">
                        <h5 class="fw-bold mb-3">Leave a Review</h5>
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
                            <div class="mb-3">
                                <label class="form-label small">Rating</label>
                                <select name="rating" class="form-select glass text-white small border-secondary">
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Good</option>
                                    <option value="3">3 - Average</option>
                                    <option value="2">2 - Poor</option>
                                    <option value="1">1 - Terrible</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Comment</label>
                                <textarea name="comment" class="form-control glass text-white border-secondary small" rows="3" placeholder="Tell us about your experience..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Submit Review</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
