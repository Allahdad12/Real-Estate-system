@extends('layouts.admin')

@section('content')
<div class="container-fluid">

  
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            All Properties
        </h4>
      
    </div>

    @if($properties->isEmpty())
        <div class="alert alert-info text-center shadow-sm">
            <i class="bi bi-info-circle"></i> No properties found.
        </div>
    @else

        @foreach($properties as $property)
    @php
        $firstImage = $property->images->first();
        $imagePath = $firstImage ? $firstImage->image_path : null;
    @endphp

    <div class="card mb-4 border-1 shadow-sm property-card">
        <div class="row g-0 position-relative">

            <!-- Image -->
            <div class="col-md-4 position-relative">
                @if($imagePath)
                    <img src="{{ asset('storage/' . $imagePath) }}"
                         class="img-fluid w-100 h-100 rounded-start"
                         style="object-fit:cover; min-height:220px;">
                @else
                    <div class="bg-light h-100 d-flex align-items-center justify-content-center rounded-start">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                @endif

                <!-- Status Badge -->
                <span class="position-absolute top-0 start-0 m-2 badge 
                    @if($property->status == 'available') bg-success
                    @elseif($property->status == 'sold') bg-danger
                    @else bg-warning text-dark @endif">
                    {{ ucfirst($property->status) }}
                </span>
            </div>

            <!-- Content -->
            <div class="col-md-8">
                <div class="card-body d-flex flex-column h-100">

                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold text-dark mb-0">{{ $property->title }}</h5>
                        <h5 class="text-primary mb-0">${{ number_format($property->price, 2) }}</h5>
                    </div>

                    <p class="text-muted mb-2">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        {{ $property->city }} – {{ $property->location }}
                    </p>

                    <p class="text-muted small mb-3">
                        {{ Str::limit($property->description, 140) ?? 'No description available.' }}
                    </p>

                    <div class="d-flex flex-wrap gap-4 text-muted mb-3">
                        <span><i class="bi bi-house-door text-primary"></i> {{ ucfirst($property->property_type) }}</span>
                        <span><i class="bi bi-arrows-fullscreen text-primary"></i> {{ $property->size }} sqft</span>
                        <span><i class="bi bi-door-open text-primary"></i> {{ $property->bedrooms ?? '—' }} Beds</span>
                        <span><i class="bi bi-droplet text-primary"></i> {{ $property->bathrooms ?? '—' }} Baths</span>
                    </div>

                    <div class="mt-auto d-flex justify-content-between align-items-center border-top pt-2">
                        <small class="text-muted">
                            <i class="bi bi-calendar-event text-primary"></i>
                            {{ $property->created_at->format('d M Y') }}
                        </small>

                        <div class="btn-group">
                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                               class="btn btn-sm btn-outline-primary me-2" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('admin.properties.destroy', $property->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        title="Delete"
                                        onclick="return confirm('Delete this property?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endforeach


      
        <div class="mt-4 d-flex justify-content-center">
            {{ $properties->links() }}
        </div>

    @endif

</div>



@endsection