@extends('layouts.simple')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">
                    @if(request()->query())
                        Search Results
                    @else
                        All Properties
                    @endif
                </h2>

                <p class="text-muted mb-0">
                    {{ $properties->count() }} properties found
                </p>
            </div>

            @if(request()->query())
                <a href="{{ route('properties') }}" class="btn btn-outline-secondary btn-sm mt-3 mt-md-0">
                    <i class="bi bi-x-circle me-1"></i> Clear Filters
                </a>
            @endif
        </div>

        <!-- Active Filters -->
        @if(request()->query())
            <div class="alert alert-light border mb-4">
                <strong>Filters:</strong>
                @if(request('search'))
                    <span class="badge bg-primary me-1">Keyword: {{ request('search') }}</span>
                @endif
                @if(request('city'))
                    <span class="badge bg-info text-dark me-1">City: {{ request('city') }}</span>
                @endif
                @if(request('type'))
                    <span class="badge bg-warning text-dark me-1">Type: {{ ucfirst(request('type')) }}</span>
                @endif
                @if(request('min_price'))
                    <span class="badge bg-success me-1">Min: {{ number_format(request('min_price')) }}</span>
                @endif
                @if(request('max_price'))
                    <span class="badge bg-danger me-1">Max: {{ number_format(request('max_price')) }}</span>
                @endif
            </div>
        @endif

        <!-- Property Grid -->
        <div class="row g-4">

            @if($properties->count())

                @foreach($properties as $property)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm property-card">

                        <!-- Image -->
                        <div class="position-relative">
                            <img
                                src="{{ $property->images->first()
                                        ? asset('storage/'.$property->images->first()->image_path)
                                        : asset('images/no-image.jpg') }}"
                                class="card-img-top"
                                style="height:220px; object-fit:cover;"
                                alt="{{ $property->title }}">

                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                                {{ ucfirst($property->status ?? 'Available') }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="card-body d-flex flex-column">

                            <h5 class="fw-semibold mb-1">
                                {{ $property->title }}
                            </h5>

                            <p class="text-primary fw-bold mb-2">
                                PKR {{ number_format($property->price) }}
                            </p>

                            <p class="text-muted small mb-3">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                {{ $property->city }}
                            </p>

                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span>
                                    <i class="bi bi-house-door-fill text-primary"></i>
                                    {{ ucfirst($property->property_type) }}
                                </span>
                                <span>
                                    <i class="bi bi-arrows-fullscreen text-primary"></i>
                                    {{ $property->size }} sqft
                                </span>
                            </div>

                            <div class="d-flex justify-content-between text-muted small mb-4">
                                <span>
                                    <i class="bi bi-door-open-fill text-primary"></i>
                                    {{ $property->bedrooms ?? 0 }} Beds
                                </span>
                                <span>
                                    <i class="bi bi-droplet-fill text-primary"></i>
                                    {{ $property->bathrooms ?? 0 }} Baths
                                </span>
                            </div>

                            <a href="{{ route('properties.show', $property->id) }}"
                               class="btn btn-primary w-100 mt-auto">
                                <i class="bi bi-eye me-1"></i> View Details
                            </a>

                        </div>
                    </div>
                </div>
                @endforeach

            @else
                <div class="col-12">
                    <div class="alert alert-warning text-center py-5">
                        <i class="bi bi-search fs-2 d-block mb-3"></i>
                        <h5>No Properties Found</h5>
                        <p class="mb-0">Try adjusting your search filters.</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>

@endsection
