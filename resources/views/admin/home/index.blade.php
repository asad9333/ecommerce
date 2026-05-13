@extends('layouts.app')
@section('title', 'Home')
@section('content')

<div class="py-5 mb-5 bg-primary text-white rounded">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Welcome to E-Shop</h1>
                <p class="lead">Amazing products at unbeatable prices!</p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Shop Now</a>
            </div>
        </div>
    </div>
</div>

<h2 class="text-center mb-4">Featured Products</h2>
<div class="row g-4">
    @forelse($products as $product)
    <div class="col-md-3">
        <div class="card h-100 shadow-sm">
            <img src="{{ $product->image ?: 'https://picsum.photos/seed/'.$product->id.'/300/200' }}"
                 class="card-img-top" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <small class="text-muted">{{ $product->category }}</small>
                <h6 class="card-title">{{ $product->name }}</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold">${{ number_format($product->price, 2) }}</span>
                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted">No products yet</div>
    @endforelse
</div>

<div class="text-center mt-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">View All Products</a>
</div>
@endsection