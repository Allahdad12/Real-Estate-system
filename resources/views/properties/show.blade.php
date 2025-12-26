@extends('layouts.simple')

@section('content')
<div class="container py-5">

    <!-- Title & Price -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold">{{ $property->title }}</h2>
            <p class="text-muted mb-0">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                {{ $property->city }}, {{ $property->location }}
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <h3 class="text-primary fw-bold">
                PKR {{ number_format($property->price) }}
            </h3>
            <span class="badge bg-success">
                {{ ucfirst($property->status) }}
            </span>
        </div>
    </div>

    <div class="row g-4">

        <!-- Images -->
        <div class="col-lg-7">
            <div class="row g-2">
                @forelse($property->images as $img)
                    <div class="col-6">
                        <img 
                            src="{{ asset('storage/'.$img->image_path) }}"
                            class="img-fluid rounded shadow-sm"
                            style="height:220px; width:100%; object-fit:cover;">
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-light rounded d-flex justify-content-center align-items-center" style="height:300px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Details & Inquiry -->
        <div class="col-lg-5">

            <!-- Property Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="fw-semibold mb-3">Property Details</h5>

                    <div class="row g-3 text-muted">
                        <div class="col-6">
                            <i class="bi bi-house-door-fill text-primary"></i>
                            {{ ucfirst($property->property_type) }}
                        </div>
                        <div class="col-6">
                            <i class="bi bi-arrows-fullscreen text-primary"></i>
                            {{ $property->size }} sqft
                        </div>
                        <div class="col-6">
                            <i class="bi bi-door-open-fill text-primary"></i>
                            {{ $property->bedrooms ?? 0 }} Bedrooms
                        </div>
                        <div class="col-6">
                            <i class="bi bi-droplet-fill text-primary"></i>
                            {{ $property->bathrooms ?? 0 }} Bathrooms
                        </div>
                    </div>

                    <hr>

                    <p class="text-muted small">
                        {{ $property->description }}
                    </p>

                </div>
            </div>

            <!-- Inquiry Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-semibold mb-3">
                        <i class="bi bi-chat-dots-fill text-primary me-1"></i>
                        Send Inquiry
                    </h5>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('properties.inquiry',$property->id) }}">
                        @csrf

                        <div class="mb-2">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>

                        <div class="mb-2">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>

                        <div class="mb-2">
                            <input type="text" name="phone" class="form-control" placeholder="Your Phone">
                        </div>

                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="3" placeholder="Message"></textarea>
                        </div>

                        <button class="btn btn-primary w-100">
                            <i class="bi bi-send-fill me-1"></i>
                            Send Inquiry
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
