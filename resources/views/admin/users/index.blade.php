@extends('layouts.admin')
@section('title', 'Users')
@section('content')

<div class="card shadow">
    <div class="card-header">
        <h5 class="mb-0">Customers ({{ $users->count() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Orders</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? 'N/A' }}</td>
                    <td><span class="badge bg-primary">{{ $user->orders_count }}</span></td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No customers yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection