@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">Price <span class="text-accent">Comparison</span></h2>
            <p class="text-secondary">Find the best prices for your favorite dishes.</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('comparison') }}" method="GET" class="row g-2">
                <div class="col-md-7">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control glass text-white" placeholder="Search dish name...">
                </div>
                <div class="col-md-5">
                    <select name="sort" class="form-select glass text-white" onchange="this.form.submit()">
                        <option value="">Sort By</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card glass overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0">
                <thead class="table-active">
                    <tr>
                        <th class="ps-4">Dish</th>
                        <th>Restaurant</th>
                        <th>Rating</th>
                        <th>Price</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr class="align-middle">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item->image }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold">{{ $item->name }}</div>
                                        <div class="small text-secondary">{{ $item->category->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->restaurant->name }}</td>
                            <td>
                                <i class="bi bi-star-fill text-accent small"></i>
                                <span class="small">{{ $item->restaurant->rating }}</span>
                            </td>
                            <td class="fw-bold text-accent">${{ $item->price }}</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="food_item_id" value="{{ $item->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                No items found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $items->appends(request()->query())->links() }}
    </div>
</div>
@endsection
