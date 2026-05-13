@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Contact</li>
                    </ol>
                </nav>
                
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <i class="bi bi-envelope display-4 mb-3 d-block"></i>
                        <h2 class="mb-0">Get In Touch</h2>
                    </div>
                    <div class="card-body p-5">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-lg-8">
                                <form method="POST" action="{{ route('contact.store') }}">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name *</label>
                                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Subject</label>
                                            <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}">
                                            @error('subject')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Message *</label>
                                            <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="6" required>{{ old('message') }}</textarea>
                                            @error('message')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                                <i class="bi bi-send me-2"></i>Send Message
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-lg-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">Contact Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <h6><i class="bi bi-geo-alt me-2 text-primary"></i>Address</h6>
                                            <p class="mb-0">123 E-Commerce Street<br>Business City, BC 12345</p>
                                        </div>
                                        <div class="mb-4">
                                            <h6><i class="bi bi-telephone me-2 text-primary"></i>Phone</h6>
                                            <p class="mb-0">+1 (555) 123-4567</p>
                                        </div>
                                        <div class="mb-4">
                                            <h6><i class="bi bi-envelope me-2 text-primary"></i>Email</h6>
                                            <p class="mb-0">info@eshop.com</p>
                                        </div>
                                        <div class="mb-4">
                                            <h6><i class="bi bi-clock me-2 text-primary"></i>Business Hours</h6>
                                            <p class="mb-0">Mon - Fri: 9AM - 6PM<br>Sat - Sun: 10AM - 4PM</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
