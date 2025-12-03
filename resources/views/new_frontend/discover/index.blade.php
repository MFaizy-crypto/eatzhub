@extends('layouts.front', ['class' => ''])

@section('content')
<style>
    .alert-warning {
    color: #fb6340;
    background-color: #20B2AA;
    border-color: #fc7c5f;
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 2.5rem !important; }
        .hero-desc { font-size: 1.2rem !important; }
        .support-title { font-size: 2rem !important; }
        .support-subtitle { font-size: 1.5rem !important; }
        .support-text { font-size: 1.1rem !important; }
    }
</style>
<body>

    <!-- Hero Section -->
    <section class="py-5 position-relative" style="
    background-image: linear-gradient(
        to bottom right,
        color-mix(in oklab, #20B2AA 20%, transparent),
        transparent
    );
    min-height: 50vh;
    ">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8 col-12">
                <!-- Main Heading -->
                <h1 class="hero-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; color: #2C3E50; margin-bottom: 1rem;">
                    {{ ucwords(str_replace('-', ' ', $filter)) }} Restaurants
                </h1>

                <!-- Description -->
                <p class="hero-desc" style="font-family: 'Poppins', sans-serif; font-size: 1.70rem; color: #6c757d; margin-bottom: 3rem;">
                    @if($filter == 'top-near-you' && !$hasLocation)
                        Please set your location to see restaurants near you
                    @else
                        Discover amazing restaurants
                        @if($hasLocation)
                            near {{ $userLocation }}
                        @endif
                    @endif
                </p>

                <!-- Location Search Bar (Only show for top-near-you when no location) -->
                @if($filter == 'top-near-you' && !$hasLocation)
               <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="position-relative">
                            <form action="{{ route('explore.filter', 'top-near-you') }}" method="GET" id="locationForm">
                                <input type="text"
                                    name="location"
                                    class="form-control ps-5 rounded-pill border-0 shadow-sm"
                                    placeholder="Enter your address to see restaurants near you..."
                                    style="background: #f8f9fa; height: 60px; font-size: 1.1rem;"
                                    id="locationInput"
                                    required>
                                <i class="fas fa-map-marker-alt position-absolute top-50 start-0 translate-middle-y ms-3"
                                style="color: #20B2AA; font-size: 1.2rem; cursor: pointer; z-index: 10;"
                                id="locationIcon"
                                title="Click to use your current location"></i>
                                <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y me-3 rounded-pill text-white" style="background-color: #20B2AA; border: none;">
                                    <i class="fas fa-search me-2"></i>Find
                                </button>
                            </form>
                        </div>
                        <p class="text-muted mt-2">
                            <small><i class="fas fa-info-circle me-1"></i>We'll show you the best restaurants in your area</small>
                        </p>
                    </div>
                </div>
                @endif
            </div>
            </div>
        </div>
    </section>

    <!-- Location Required Alert -->
    @if($filter == 'top-near-you' && !$hasLocation && !request()->has('location'))
    <section class="py-4">
        <div class="container">
            <div class="alert alert-warning alert-dismissible fade show rounded-3" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-map-marker-alt me-3 fs-4" style="color: #ffff;"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Location Required</h5>
                        <p class="mb-0">Please set your location above to see restaurants near you.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Italian Cuisine Section -->
    @if($hasLocation || $filter != 'top-near-you')
    <section class="py-5 position-relative" style="background-color: white;">
        <!-- Background Image Layer -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
        background: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
        opacity: 0.1;
        z-index: 0;
        "></div>

        <div class="container position-relative" style="z-index: 1;">
            <!-- Search and Filter Row -->
            <div class="row mb-4">
                <!-- Search Filter on Left -->
                <div class="col-lg-4 mb-3">
                    <div class="position-relative">
                        <input type="text" class="form-control ps-5 rounded-pill border-0 shadow-sm" placeholder="Search restaurants..." style="background: #f8f9fa;">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3" style="color: #20B2AA;"></i>
                    </div>
                </div>

                <!-- Location Display -->
                @if($hasLocation)
                <div class="col-lg-8">
                    <div class="d-flex justify-content-lg-end align-items-center">
                        <div class="bg-light rounded-pill px-4 py-2 d-flex align-items-center">
                            <i class="fas fa-map-marker-alt me-2" style="color: #20B2AA;"></i>
                            <span class="fw-semibold">Location: {{ $userLocation }}</span>
                            <a href="?clear_location=1" class="text-muted ms-3" title="Change location" id="clearLocation">
    <i class="fas fa-times"></i>
</a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Section Header -->
            <div class="row align-items-center mb-4">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-dark">
                        <span style="color: #20B2AA;">{{ ucwords(str_replace('-', ' ', $filter)) }}</span> Restaurants
                        @if($hasLocation)
                            <br><small class="fs-6 text-muted">Near {{ $userLocation }}</small>
                        @endif
                    </h2>
                    <p class="lead text-muted">
                        @if($restorants->count() > 0)
                            Found {{ $restorants->count() }} restaurant(s)
                        @else
                            No restaurants found for this filter
                        @endif
                    </p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <!-- You can keep or modify this button -->
                </div>
            </div>

            <!-- Restaurant Cards -->
            @if($restorants->count() > 0)
            <div class="row">
    @foreach($restorants as $restaurant)
    <?php $link = route('vendor', ['alias' => $restaurant->alias]); ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card restaurant-card h-100 border-0 shadow rounded-4">
            <div class="card-img-top position-relative" style="height: 220px; background-image: url('{{ $restaurant->logom ?? config('global.restorant_details_image') }}'); background-size: cover; background-position: center;">
                <div class="position-absolute top-0 end-0 m-3 bg-white rounded-pill px-3 py-1 d-flex align-items-center">
                    <i class="fas fa-star text-warning me-1"></i>
                    {{ number_format($restaurant->averageRating, 1, '.', ',') }}
                </div>
            </div>

            <div class="card-body">
                <div class="fw-bold text-uppercase small mb-2" style="color: #20B2AA;">
                    {{ optional($restaurant->systemcategories->first())->name ?? __('Various cuisines') }}
                </div>

                <h5 class="card-title">
                    <a class="text-decoration-none text-dark" href="{{ $link }}">{{ $restaurant->name }}</a>
                </h5>

                <p class="card-text text-muted">
                    {{ Str::limit($restaurant->description, 120, '...') }}
                </p>

                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="fw-bold" style="color: #20B2AA;">
                        {{ __('Minimum:') }} @money($restaurant->minimum, config('settings.cashier_currency'), config('settings.do_convertion'))
                    </span>

                    <span class="d-flex align-items-center" style="color: #20B2AA;">
                        <i class="fas fa-clock me-1" style="color: #20B2AA;"></i>
                        {{ rand(15, 45) }}–{{ rand(30, 60) }} min
                    </span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-utensils fs-1 text-muted mb-3"></i>
                <h4 class="text-muted">No restaurants found</h4>
                <p class="text-muted">Try adjusting your filters or location</p>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- Ready to Support Section -->
    <section style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); padding: 5rem 0; color: white; text-align: center; box-shadow: 0 10px 30px rgba(32, 178, 170, 0.3);">
        <div style="max-width: 1140px; margin: 0 auto; padding: 0 15px;">
            <h2 class="support-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1); color: #FFFFFF !important;">
                Ready to Start Earning?
            </h2>
            <p class="support-subtitle" style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem; line-height: 1.3;">
                Start earning from every restaurant, the bigger the more you make!
            </p>
            <p class="support-text" style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; font-weight: 600; margin-bottom: 2rem; opacity: 0.95;">
                Earn Recurring monthly commission!
            </p>
            <button style="background-color: white; color: #20B2AA; border: none; border-radius: 50rem; padding: 1rem 3rem; font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.2rem; cursor: pointer; margin-bottom: 1.5rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.1);"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.2)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)';">
                Apply Now - It's Free
            </button>
            <p style="font-family: 'Poppins', sans-serif; margin-bottom: 0; font-size: 1.1rem; opacity: 0.85; font-weight: 400;">
                Join hundreds of partners earning with EatzHub
            </p>
        </div>
    </section>

    <!-- JavaScript for Location Handling -->
 <!-- JavaScript for Location Handling -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const locationForm = document.getElementById('locationForm');
    const locationInput = document.getElementById('locationInput');
    const locationIcon = document.getElementById('locationIcon');

     const clearLocationLink = document.getElementById('clearLocation');
    // Function to get current location
    function getCurrentLocation() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser. Please enter your address manually.');
            return;
        }

        // Show loading state
        locationInput.placeholder = "Detecting your location...";
        locationIcon.className = 'fas fa-spinner fa-spin position-absolute top-50 start-0 translate-middle-y ms-3';

        navigator.geolocation.getCurrentPosition(
            // Success callback
            async function(position) {
                try {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    // Reverse geocoding to get address from coordinates
                    const address = await reverseGeocode(lat, lng);

                    if (address) {
                        locationInput.value = address;
                        locationInput.placeholder = "Address detected! Click Find to see restaurants.";
                    } else {
                        locationInput.placeholder = "Location detected! Please enter your exact address...";
                        locationInput.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    }
                } catch (error) {
                    console.error('Reverse geocoding failed:', error);
                    locationInput.placeholder = "Location detected! Please enter your exact address...";
                    locationInput.value = `${position.coords.latitude.toFixed(6)}, ${position.coords.longitude.toFixed(6)}`;
                }

                // Restore icon
                locationIcon.className = 'fas fa-map-marker-alt position-absolute top-50 start-0 translate-middle-y ms-3';
            },
            // Error callback
            function(error) {
                console.log('Location detection failed:', error);

                let errorMessage = "Enter your address to see restaurants near you...";
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = "Location access denied. Please enter your address manually.";
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = "Location information unavailable. Please enter your address.";
                        break;
                    case error.TIMEOUT:
                        errorMessage = "Location request timed out. Please enter your address.";
                        break;
                    default:
                        errorMessage = "Unable to get location. Please enter your address.";
                        break;
                }

                locationInput.placeholder = errorMessage;
                locationIcon.className = 'fas fa-map-marker-alt position-absolute top-50 start-0 translate-middle-y ms-3';

                // Show alert for permission denied
                if (error.code === error.PERMISSION_DENIED) {
                    alert('Please allow location access or enter your address manually to see restaurants near you.');
                }
            },
            // Options
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
    }

    // Reverse geocoding function using OpenStreetMap Nominatim
    async function reverseGeocode(lat, lng) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
            const data = await response.json();

            if (data && data.display_name) {
                return data.display_name;
            }
            return null;
        } catch (error) {
            console.error('Reverse geocoding error:', error);
            return null;
        }
    }

    // Add click event to location icon
    if (locationIcon) {
        locationIcon.addEventListener('click', function(e) {
            e.preventDefault();
            getCurrentLocation();
        });

        // Add hover effects
        locationIcon.addEventListener('mouseenter', function() {
            this.style.color = '#008B8B';
            this.style.transform = 'scale(1.1)';
        });

        locationIcon.addEventListener('mouseleave', function() {
            this.style.color = '#20B2AA';
            this.style.transform = 'scale(1)';
        });
    }

    // Auto-detect location on page load (optional)
    if (locationInput && !locationInput.value) {
        // You can enable this if you want auto-detection on page load
        // getCurrentLocation();
    }

      if (clearLocationLink) {
        clearLocationLink.addEventListener('click', function(e) {
            e.preventDefault();

            if (confirm('Clear your current location?')) {
                // Clear the cookie via AJAX
                fetch('{{ route("clear.location.ajax") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reload the page without the location
                        window.location.href = '{{ route("explore.filter", $filter) }}';
                    }
                })
                .catch(error => {
                    console.error('Error clearing location:', error);
                    // Fallback to regular method
                    window.location.href = this.href;
                });
            }
        });
    }
});
</script>

</body>
@endsection
