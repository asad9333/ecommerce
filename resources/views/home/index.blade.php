@extends('layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1 class="display-4 fw-bold text-primary">Welcome to E-Commerce Shop</h1>
                <p class="lead">Discover amazing products at unbeatable prices</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Shop Now</a>
            </div>
        </div>
        <h2 class="h3 mb-4">Featured Products</h2>
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-img-top position-relative overflow-hidden" style="height: 220px;">
                        <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image) }}"
                             class="card-img-top w-100 h-100 object-fit-cover"
                             alt="{{ $product->name }}">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-category text-muted small mb-1">{{ $product->category ?? 'General' }}</h6>
                        <h5 class="card-title">{{ Str::limit($product->name, 40) }}</h5>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <h4 class="text-danger mb-0">${{ number_format($product->price, 2) }}</h4>
                            <div>
                                @if($product->stock > 0)
                                    <span class="badge bg-success fs-6">In Stock ({{ $product->stock }})</span>
                                @else
                                    <span class="badge bg-danger fs-6">Out of Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <div class="d-grid gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                            @if($product->stock > 0)
                            {{-- ✅ FIX: $product pass kiya route mein --}}
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-cart-plus me-1"></i>Add to Cart
                                </button>
                            </form>
                            @else
                            <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
                View All Products <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

@endsection