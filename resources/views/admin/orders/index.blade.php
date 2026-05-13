@extends('layouts.admin')

@section('title', 'Orders')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-cart-check me-2 text-primary"></i>All Orders
            <span class="badge bg-secondary ms-1">{{ $orders->count() }}</span>
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Total</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Address</th>
                    <th class="py-3">Date</th>
                    <th class="py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="px-4 align-middle fw-semibold">#{{ $order->id }}</td>
                    <td class="align-middle">{{ $order->user->name ?? 'Guest' }}</td>
                    <td class="align-middle text-success fw-semibold">
                        ${{ number_format($order->total_price, 2) }}
                    </td>
                    <td class="align-middle">
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                            @csrf
                            <select name="status" class="form-select form-select-sm" style="width:130px;" onchange="this.form.submit()">
                                @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="align-middle">
                        <small class="text-muted">{{ Str::limit($order->shipping_address, 30) }}</small>
                    </td>
                    <td class="align-middle text-muted small">
                        {{ $order->created_at->format('d M Y') }}
                    </td>
                    <td class="align-middle">
                        <a href="{{ route('admin.orders.items', $order) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox display-4 d-block mb-2"></i>
                        No orders yet
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection