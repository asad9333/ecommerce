@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="card border-0 shadow">
                    <div class="card-body p-5">
                        <div class="mb-5">
                            <i class="bi bi-check-circle-fill display-1 text-success mb-4"></i>
                            <h1 class="display-4 fw-bold text-success mb-3">Thank You!</h1>
                            <p class="lead">Your order has been placed successfully.</p>
                            <div class="alert alert-success">
                                <strong>Order ID:</strong> #{{ $order->id }}<br>
                                <strong>Total:</strong> ${{ number_format($order->total_price, 2) }}<br>
                                <strong>Status:</strong> {{ ucfirst($order->status) }}
                            </div>
                        </div>
                        
                        <h4 class="mb-4">Order Items</h4>
                        <div class="table-responsive mb-5">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="{{ route('home') }}" class="btn btn-primary w-100">
                                    <i class="bi bi-house-door me-2"></i>Continue Shopping
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-shop me-2"></i>Browse Products
                                </a>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-outline-secondary w-100" onclick="window.print()">
                                    <i class="bi bi-printer me-2"></i>Print Receipt
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
