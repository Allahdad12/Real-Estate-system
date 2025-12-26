@extends('layouts.simple')

@section('content')
    <!-- Hero Section -->
<section id="home" class="hero bg-dark text-light py-5">
    <div class="container text-center fade-in">
        <h1 class="display-4 fw-bold">Find Your Dream Home</h1>
        <p class="lead mb-4">Discover premium properties with expert guidance and unparalleled service.</p>

 <form method="GET" action="{{ route('properties') }}" class="row g-3 justify-content-center bg-white p-4 rounded shadow-lg">

          
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search property">
            </div>

           
            <div class="col-md-2">
                <input type="text" name="city" class="form-control" placeholder="City">
            </div>

           
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">Any Type</option>
                    <option value="house">House</option>
                    <option value="plot">Plot</option>
                    <option value="flat">Flat</option>
                    <option value="office">Office</option>
                </select>
            </div>

           
            <div class="col-md-2">
                <input type="number" name="min_price" class="form-control" placeholder="Min Price" min="0">
            </div>

           
            <div class="col-md-2">
                <input type="number" name="max_price" class="form-control" placeholder="Max Price" min="0">
            </div>

           
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary ">
                    <i class="bi bi-search me-2"></i> Search
                </button>
            </div>

        </form>
    </div>
</section>

    <!-- Services Section -->
    <section id="services" class="section-padding">
        <div class="container">
            <h2 class="text-center mb-5">Our Services</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4 fade-in">
                    <div class="services-icon"><i class="bi bi-house"></i></div>
                    <h5>Property Sales</h5>
                    <p>Expert assistance in buying or selling homes, with market insights and negotiation expertise.</p>
                </div>
                <div class="col-md-4 mb-4 fade-in">
                    <div class="services-icon"><i class="bi bi-key"></i></div>
                    <h5>Rental Management</h5>
                    <p>End-to-end rental services, from tenant screening to maintenance and lease management.</p>
                </div>
                <div class="col-md-4 mb-4 fade-in">
                    <div class="services-icon"><i class="bi bi-graph-up"></i></div>
                    <h5>Investment Consulting</h5>
                    <p>Strategic advice on real estate investments, appraisals, and emerging market trends.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section id="stats" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-5">Our Achievements</h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="stat-number">500+</div>
                    <p>Properties Sold</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">1,200+</div>
                    <p>Happy Clients</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">20+</div>
                    <p>Years Experience</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">98%</div>
                    <p>Client Satisfaction</p>
                </div>
            </div>
        </div>
    </section>

<!-- Featured Properties -->
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Featured Properties</h2>
            <p class="text-muted">Hand-picked properties just for you</p>
        </div>

        <div class="row g-4">

            @foreach($properties as $property)
            <div class="col-md-4">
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

                        <!-- Status -->
                        <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                            {{ ucfirst($property->status ?? 'Available') }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">

                        <h5 class="fw-semibold mb-1">
                            {{ $property->title }}
                        </h5>

                        <p class="text-primary fw-bold mb-2">
                            ${{ number_format($property->price) }}
                        </p>

                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            {{ $property->city }}
                        </p>

                        <!-- Info -->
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

        </div>
    </div>
</section>


    <!-- Testimonials Section -->
    <section id="testimonials" class="section-padding">
        <div class="container">
            <h2 class="text-center mb-5">Client Testimonials</h2>
            <div class="row">
                <div class="col-md-4 fade-in">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=60&q=80" alt="Sarah Johnson">
                            <div>
                                <p>"RealEstateCo exceeded our expectations. Professional, efficient, and truly caring."</p>
                                <cite>- Sarah Johnson</cite>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 fade-in">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=60&q=80" alt="Michael Lee">
                            <div>
                                <p>"Sold our home quickly at top dollar. Highly recommend their expertise."</p>
                                <cite>- Michael Lee</cite>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 fade-in">
                    <div class="testimonial-card">
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=60&q=80" alt="Emily Davis">
                            <div>
                                <p>"Outstanding rental management. Transparent and hassle-free."</p>
                                <cite>- Emily Davis</cite>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section id="news" class="p-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2>About Us</h2>
                    <p>We are a leading real estate agency with over 20 years of experience, dedicated to helping you find the perfect home. Our team offers personalized service, expert advice, and a commitment to your satisfaction.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1551836022-deb4988cc6c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="Our Team">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">

    </section>

        <!-- Call to Action Banner -->
    <section class="cta-banner">
        <div class="container">
            <h3>Ready to Find Your Next Home?</h3>
            <p>Contact us today for a free consultation and personalized property recommendations.</p>
            <a href="#contact" class="btn btn-light btn-lg">Get Started</a>
        </div>
    </section>
@endsection