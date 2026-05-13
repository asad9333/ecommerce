@extends('layouts.app')

@section('title', 'Products - E-Commerce Shop')

@section('content')
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <h1 class="h2 mb-3">All Products</h1>
                <div class="row g-3">
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('products.index') }}">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $search ?? '' }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=text]').value='';this.parentNode.submit();">
                                    Clear
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('products.index') }}">
                            <input type="hidden" name="search" value="{{ $search ?? '' }}">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <option value="Electronics" {{ ($category ?? '') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                                <option value="Clothing" {{ ($category ?? '') == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                                <option value="Books" {{ ($category ?? '') == 'Books' ? 'selected' : '' }}>Books</option>
                                <option value="Home" {{ ($category ?? '') == 'Home' ? 'selected' : '' }}>Home & Garden</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-img-top position-relative overflow-hidden" style="height: 220px;">
                        <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image) }}"
                             class="card-img-top w-100 h-100 object-fit-cover"
                             alt="{{ $product->name }}">
                        @if($product->stock == 0)
                            <div class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small fw-bold">
                                Sold Out
                            </div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-category text-muted small mb-1">{{ $product->category ?? 'General' }}</h6>
                        <h5 class="card-title">{{ Str::limit($product->name, 50) }}</h5>
                        <p class="card-text flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="text-danger mb-0">${{ number_format($product->price, 2) }}</h4>
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->stock > 0 ? 'In Stock (' . $product->stock . ')' : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <div class="d-flex gap-2 w-100">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary flex-fill">
                                <i class="bi bi-eye"></i> Details
                            </a>
                            @if($product->stock > 0)
                                {{-- ✅ FIX: $product pass kiya route mein --}}
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-fill">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted mb-4"></i>
                    <h3 class="text-muted">No products found</h3>
                    <p class="text-muted">Try adjusting your search or category filter.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Browse All Products</a>
                </div>
            </div>
            @endforelse
        </div>
        <div class="row mt-5">
            <div class="col-12">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection