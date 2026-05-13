{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Product Image --}}
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="img-fluid rounded shadow"
                     alt="{{ $product->name }}">
            @else
                <div class="bg-secondary d-flex align-items-center justify-content-center rounded"
                     style="height:350px; color:#fff; font-size:1.2rem;">
                    No Image
                </div>
            @endif
        </div>

        {{-- Product Details --}}
        <div class="col-md-7">
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="text-muted">{{ $product->description }}</p>
            <h4 class="text-success fw-bold">${{ number_format($product->price, 2) }}</h4>
            <p>Category: <strong>{{ $product->category ?? 'N/A' }}</strong></p>

            <hr>

            {{-- Add to Cart Form --}}
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                @csrf
                <div class="d-flex align-items-center gap-2 mb-3">
                    <label class="fw-semibold">Quantity:</label>
                    <div class="input-group" style="width: 140px;">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="changeQty(-1)">−</button>
                        <input type="number" id="qty-cart" name="quantity"
                               value="1" min="1" class="form-control text-center">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="changeQty(1)">+</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-lg me-2">
                    🛒 Add to Cart
                </button>
            </form>

            {{-- ✅ BUY NOW Button --}}
            <form action="{{ route('checkout.buyNow', $product->id) }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="quantity" id="qty-buynow" value="1">
                <button type="submit" class="btn btn-primary btn-lg">
                    ⚡ Buy Now
                </button>
            </form>

            {{-- View Cart --}}
            <div class="mt-3">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                    🛍️ View Cart
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function changeQty(delta) {
        const cartInput   = document.getElementById('qty-cart');
        const buyInput    = document.getElementById('qty-buynow');
        let val = parseInt(cartInput.value) + delta;
        if (val < 1) val = 1;
        cartInput.value = val;
        buyInput.value  = val;
    }
</script>
@endsection