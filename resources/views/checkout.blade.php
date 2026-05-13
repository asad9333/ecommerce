{{-- resources/views/checkout.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">🧾 Checkout</h2>

    <div class="row g-4">
        {{-- Shipping Form --}}
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Shipping Details</h5>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('checkout.placeOrder') }}" method="POST">
                        @csrf

                        {{-- Hidden fields for Buy Now --}}
                        @if(isset($buyNow) && $buyNow)
                            <input type="hidden" name="buy_now_product_id" value="{{ $product->id }}">
                            <input type="hidden" name="buy_now_quantity"   value="{{ $quantity }}">
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', Auth::user()->name) }}"
                                   placeholder="Muhammad Ali" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone') }}"
                                   placeholder="+92 300 0000000" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shipping Address</label>
                            <textarea name="shipping_address" class="form-control" rows="3"
                                      placeholder="House #, Street, City, Province" required>{{ old('shipping_address') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            ✅ Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Order Summary</h5>

                    @if(isset($buyNow) && $buyNow)
                        {{-- Buy Now summary --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <p class="mb-0 fw-semibold">{{ $product->name }}</p>
                                <small class="text-muted">Qty: {{ $quantity }}</small>
                            </div>
                            <span class="text-success fw-bold">
                                ${{ number_format($product->price * $quantity, 2) }}
                            </span>
                        </div>
                    @else
                        {{-- Cart items summary --}}
                        @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <p class="mb-0 fw-semibold">{{ $item->product->name }}</p>
                                    <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                </div>
                                <span class="text-success fw-bold">
                                    ${{ number_format($item->product->price * $item->quantity, 2) }}
                                </span>
                            </div>
                        @endforeach
                    @endif

                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span class="text-success">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection