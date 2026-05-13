@extends('layouts.admin')

@section('title', 'Contacts & Messages')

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
            <i class="bi bi-chat-dots me-2 text-primary"></i>All Messages
            <span class="badge bg-secondary ms-1">{{ $messages->count() }}</span>
        </h5>
        @php $unread = $messages->where('is_read', false)->count(); @endphp
        @if($unread > 0)
        <span class="badge bg-danger">{{ $unread }} Unread</span>
        @endif
    </div>

    <div class="card-body p-0">
        @forelse($messages as $message)
        <div class="p-4 border-bottom {{ $message->is_read ? '' : 'bg-light' }}">
            <div class="d-flex justify-content-between align-items-start">
                <div class="d-flex gap-3">
                    {{-- Avatar --}}
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                         style="width:44px;height:44px;background:#2c3e50;font-size:0.9rem;">
                        {{ strtoupper(substr($message->customer_name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-semibold">{{ $message->customer_name ?? 'Unknown' }}</span>
                            @if(!$message->is_read)
                            <span class="badge bg-danger" style="font-size:0.7rem;">NEW</span>
                            @endif
                            <span class="text-muted small">Order #{{ $message->order_id }}</span>
                        </div>
                        @if($message->customer_phone)
                        <div class="text-muted small mb-1">
                            <i class="bi bi-telephone me-1"></i>{{ $message->customer_phone }}
                        </div>
                        @endif
                        <p class="mb-0 text-dark">{{ $message->message }}</p>
                    </div>
                </div>

                {{-- Right side --}}
                <div class="text-end flex-shrink-0 ms-3">
                    <div class="text-muted small mb-2">
                        {{ $message->created_at->format('d M Y, h:i A') }}
                    </div>
                    @if(!$message->is_read)
                    <form action="{{ route('admin.messages.markRead', $message) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-check-lg me-1"></i>Mark Read
                        </button>
                    </form>
                    @else
                    <span class="text-success small">
                        <i class="bi bi-check-all me-1"></i>Read
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-chat-dots display-4 d-block mb-2"></i>
            No messages yet.
        </div>
        @endforelse
    </div>
</div>

@endsection