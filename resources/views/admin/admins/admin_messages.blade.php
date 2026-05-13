{{-- resources/views/admin/messages.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">📬 Admin — Order Messages</h2>

    @if($messages->isEmpty())
        <div class="alert alert-info">No messages yet.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr class="{{ $msg->is_read ? '' : 'table-warning fw-semibold' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('checkout.receipt', $msg->order_id) }}">
                                #{{ $msg->order_id }}
                            </a>
                        </td>
                        <td>{{ $msg->customer_name }}</td>
                        <td>{{ $msg->customer_phone }}</td>
                        <td>{{ $msg->message }}</td>
                        <td>{{ $msg->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            @if(!$msg->is_read)
                                <form action="{{ route('admin.messages.markRead', $msg->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success">Mark Read</button>
                                </form>
                            @else
                                <span class="badge bg-secondary">Read</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection