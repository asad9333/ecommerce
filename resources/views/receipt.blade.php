{{-- resources/views/receipt.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Success Banner --}}
            <div class="alert alert-success text-center fs-5 fw-bold">
                🎉 Order Placed Successfully!
            </div>

            {{-- Receipt Card --}}
            <div class="card shadow border-0" id="receipt-card">
                <div class="card-body p-4">

                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold mb-0">🧾 Receipt</h3>
                            <small class="text-muted">Order #{{ $order->id }}</small>
                        </div>
                        <div class="text-end">
                            <p class="mb-0 text-muted small">Date:</p>
                            <strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong>
                        </div>
                    </div>

                    <hr>

                    {{-- Customer Info --}}
                    <div class="mb-3">
                        <h6 class="fw-bold text-secondary">Customer</h6>
                        <p class="mb-1">{{ Auth::user()->name }}</p>
                        <p class="mb-1 text-muted">{{ Auth::user()->email }}</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-secondary">Shipping Address</h6>
                        <p class="mb-0">{{ $order->shipping_address }}</p>
                    </div>

                    <hr>

                    {{-- Order Items Table --}}
                    <h6 class="fw-bold text-secondary mb-2">Items Ordered</h6>
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product->name ?? 'N/A' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">${{ number_format($item->price, 2) }}</td>
                                <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <td colspan="4" class="text-end fw-bold">Total</td>
                                <td class="text-end fw-bold fs-5">
                                    ${{ number_format($order->total_price, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                    <hr>

                    {{-- Status --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">Status: </span>
                            <span class="badge bg-warning text-dark text-capitalize fs-6">
                                {{ $order->status }}
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Payment: <strong>Cash on Delivery</strong></small>
                        </div>
                    </div>

                    <hr>

                    {{-- Admin Message Confirmation --}}
                    <div class="alert alert-info mb-3">
                        📨 Your order details have been sent to our admin. We will contact you soon!
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                            🛍️ Continue Shopping
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            🖨️ Print Receipt
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Print Styles --}}
<style>
@media print {
    nav, .navbar, .alert, .d-flex.gap-2, footer { display: none !important; }
    #receipt-card { border: 1px solid #ccc !important; box-shadow: none !important; }
}
</style>
@endsection