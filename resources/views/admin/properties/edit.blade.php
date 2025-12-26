@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-12">
            <div class="">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-center text-center">
                        <h2 class="h2 mb-0 text-dark">Edit Property</h2>
                    </div>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.properties.update', $property->id) }}" enctype="multipart/form-data" id="propertyForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Property Details Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Property Details
                                </h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label fw-semibold">Property Title *</label>
                                <input type="text" name="title" id="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       placeholder="Enter property title" 
                                       value="{{ old('title', $property->title) }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="property_type" class="form-label fw-semibold">Property Type *</label>
                                <select name="property_type" id="property_type" 
                                        class="form-select @error('property_type') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    <option value="house" {{ old('property_type', $property->property_type) == 'house' ? 'selected' : '' }}>House</option>
                                    <option value="plot" {{ old('property_type', $property->property_type) == 'plot' ? 'selected' : '' }}>Plot</option>
                                    <option value="flat" {{ old('property_type', $property->property_type) == 'flat' ? 'selected' : '' }}>Flat</option>
                                    <option value="office" {{ old('property_type', $property->property_type) == 'office' ? 'selected' : '' }}>Office</option>
                                </select>
                                @error('property_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea name="description" id="description" rows="4" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          placeholder="Describe the property features, amenities, etc.">{{ old('description', $property->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Location Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-map-marker-alt me-2"></i>Location
                                </h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label fw-semibold">City *</label>
                                <input type="text" name="city" id="city" 
                                       class="form-control @error('city') is-invalid @enderror" 
                                       placeholder="Enter city" 
                                       value="{{ old('city', $property->city) }}">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label fw-semibold">Location / Address *</label>
                                <input type="text" name="location" id="location" 
                                       class="form-control @error('location') is-invalid @enderror" 
                                       placeholder="Full address or location" 
                                       value="{{ old('location', $property->location) }}">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Property Specifications -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-ruler-combined me-2"></i>Specifications
                                </h5>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="price" class="form-label fw-semibold">Price *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" name="price" id="price" 
                                           class="form-control @error('price') is-invalid @enderror" 
                                           placeholder="e.g., 250000" 
                                           value="{{ old('price', $property->price) }}">
                                </div>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="size" class="form-label fw-semibold">Size *</label>
                                <div class="input-group">
                                    <input type="text" name="size" id="size" 
                                           class="form-control @error('size') is-invalid @enderror" 
                                           placeholder="e.g., 1500" 
                                           value="{{ old('size', $property->size) }}">
                                    <span class="input-group-text">sq ft</span>
                                </div>
                                @error('size')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-2 mb-3">
                                <label for="bedrooms" class="form-label fw-semibold">Bedrooms</label>
                                <input type="number" name="bedrooms" id="bedrooms" 
                                       class="form-control @error('bedrooms') is-invalid @enderror" 
                                       placeholder="0" min="0" 
                                       value="{{ old('bedrooms', $property->bedrooms) }}">
                                @error('bedrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-2 mb-3">
                                <label for="bathrooms" class="form-label fw-semibold">Bathrooms</label>
                                <input type="number" name="bathrooms" id="bathrooms" 
                                       class="form-control @error('bathrooms') is-invalid @enderror" 
                                       placeholder="0" min="0" 
                                       value="{{ old('bathrooms', $property->bathrooms) }}">
                                @error('bathrooms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Property Images -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-images me-2"></i>Property Images
                                </h5>
                                
                                <!-- Current Images -->
                                @if($property->images && count($property->images) > 0)
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Current Images</label>
                                    <div class="alert alert-info">
                                        <small>
                                            <i class="fas fa-info-circle me-1"></i>
                                            Existing images will be kept. Upload new images to add to existing ones.
                                        </small>
                                    </div>
                                    
                                    <div class="row g-2 mb-3">
                                        @foreach($property->images as $image)
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="card border position-relative">
                                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                     class="card-img-top" 
                                                     style="height: 120px; object-fit: cover;" 
                                                     alt="Property Image">
                                                <div class="card-body p-2">
                                                    <small class="text-muted d-block text-truncate">Image {{ $loop->iteration }}</small>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                
                                <!-- New Image Upload -->
                                <div>
                                    <label for="images" class="form-label fw-semibold">Add New Images</label>
                                    <div class="alert alert-secondary">
                                        <small>
                                            <i class="fas fa-plus-circle me-1"></i>
                                            Select additional images to upload (optional).
                                        </small>
                                    </div>
                                    
                                    <input type="file" name="image[]" id="images" multiple 
                                           class="form-control @error('image.*') is-invalid @enderror @error('image') is-invalid @enderror"
                                           accept="image/*">
                                    
                                    @error('image.*')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    
                                    <!-- New Image Preview -->
                                    <div class="mt-3" id="imagePreview">
                                        <div class="row g-2" id="previewContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                      
                        @if(isset($property->status))
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-cog me-2"></i>Property Status
                                </h5>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label fw-semibold">Status *</label>
                                    <select name="status" id="status" 
                                            class="form-select @error('status') is-invalid @enderror">
                                        <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                                        <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                                        <option value="pending" {{ old('status', $property->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-center gap-3 pt-4 border-top">
                                    <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Cancel
                                    </a>
                                    <button type="reset" class="btn btn-outline-warning">
                                        <i class="fas fa-redo me-1"></i> Reset Changes
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Update Property
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('images');
    const previewContainer = document.getElementById('previewContainer');
    
    // New image preview
    imageInput.addEventListener('change', function() {
        previewContainer.innerHTML = '';
        
        if (this.files && this.files.length > 0) {
            for (let i = 0; i < this.files.length; i++) {
                const file = this.files[i];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-lg-3';
                    
                    const preview = document.createElement('div');
                    preview.className = 'card border';
                    preview.innerHTML = `
                        <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;" alt="Preview">
                        <div class="card-body p-2">
                            <small class="text-muted d-block text-truncate">${file.name}</small>
                            <small class="text-muted">${(file.size / 1024).toFixed(2)} KB</small>
                            <small class="text-success d-block"><i class="fas fa-plus-circle me-1"></i> New</small>
                        </div>
                    `;
                    
                    col.appendChild(preview);
                    previewContainer.appendChild(col);
                };
                
                reader.readAsDataURL(file);
            }
        }
    });
    
    // Confirm before deleting images
    const deleteCheckboxes = document.querySelectorAll('input[name="delete_images[]"]');
    deleteCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                const imageCard = this.closest('.card');
                imageCard.classList.add('border-danger');
                imageCard.style.opacity = '0.7';
                
                // Show confirmation
                const confirmed = confirm('Are you sure you want to delete this image? This action cannot be undone.');
                if (!confirmed) {
                    this.checked = false;
                    imageCard.classList.remove('border-danger');
                    imageCard.style.opacity = '1';
                }
            } else {
                const imageCard = this.closest('.card');
                imageCard.classList.remove('border-danger');
                imageCard.style.opacity = '1';
            }
        });
    });
    
    // Price formatting
    const priceInput = document.getElementById('price');
    priceInput.addEventListener('blur', function() {
        const value = this.value.replace(/[^0-9.]/g, '');
        if (value) {
            this.value = parseFloat(value).toLocaleString('en-US');
        }
    });
    
    priceInput.addEventListener('focus', function() {
        this.value = this.value.replace(/[^0-9.]/g, '');
    });
    
    // Form validation
    const form = document.getElementById('propertyForm');
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
                if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'This field is required';
                    field.parentNode.appendChild(errorDiv);
                }
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
});
</script>
@endpush

<style>
.card.border-danger {
    border: 2px solid #dc3545 !important;
}

.position-relative {
    position: relative;
}

.form-check-input:checked {
    background-color: #dc3545;
    border-color: #dc3545;
}

.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>

@endsection