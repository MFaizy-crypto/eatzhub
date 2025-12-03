<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EatzHub - The Future of Food Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

      <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('argonfront/img/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('argonfront/img/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('argonfront/img/favicon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('argonfront/img/favicon.png') }}">
    @notifyCss

    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="{{ asset('argonfront') }}/css/font-awesome.css" rel="stylesheet" />
    <link href="{{ asset('argonfront') }}/css/nucleo-svg.css" rel="stylesheet" />
    <link href="{{ asset('argonfront') }}/css/nucleo-icons.css" rel="stylesheet">

    <!-- Using for Front Color new desing  -->
<!-- Close for Front new design  -->

    <!-- CSS Files -->
    <link href="{{ asset('argonfront') }}/css/argon-design-system.min.css?v=1.4.0" rel="stylesheet" />

    <!-- Custom CSS -->
    <link type="text/css" href="{{ asset('custom') }}/css/custom.css" rel="stylesheet">

    <!-- Select2 -->
    <link type="text/css" href="{{ asset('custom') }}/css/select2.min.css" rel="stylesheet">



    <style>
        :root {
            --primary-teal: #20B2AA;
            --dark-teal: #008B8B;
            --light-teal: #E0FFFF;
            --dark-gray: #2C3E50;
            --light-gray: #7F8C8D;
            --white: #FFFFFF;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        /* Custom styles that can't be replaced with Bootstrap */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/hero-bg.png') }}');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        .hero-teal {
            color: var(--primary-teal);
            text-shadow: 0 0 10px rgba(32, 178, 170, 0.8),
                0 0 20px rgba(32, 178, 170, 0.6),
                0 0 30px rgba(32, 178, 170, 0.4);
        }

        .feature-card, .growth-card {
            transition: transform 0.3s ease;
            border: 1px solid rgba(32, 178, 170, 0.2);
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .restaurant-card {
            transition: all 0.4s ease;
        }

        .restaurant-card:hover {
            transform: translateY(-10px) scale(1.02);
        }

        .support-section {
            background: linear-gradient(135deg, var(--primary-teal) 0%, var(--dark-teal) 100%);
        }
        .custom-btn{
            background: var(--primary-teal);
        }


        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 80vh;
            }
        }
    </style>
</head>
<body>
    <!-- Modern White Material Navbar -->
            {{-- Include Navbar --}}
         <!-- Navbar -->
    @if(config('app.isft'))
        @include('layouts.menu.top')
    @else
        @include('layouts.menu.top_justlogo')
    @endif

    <!-- End Navbar -->

    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center justify-content-center text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12">
                    <h1 class="display-1 fw-bold mt-5">
                        <span class="d-block">Welcome To</span>
                        <span class="hero-teal d-block">EatzHub</span>
                    </h1>

                  @if(config('settings.enable_location_search'))
                    <form action="{{ route('front') }}">
                        <div class="position-relative mx-auto mb-4" style="max-width: 500px;">
                            <!-- Input -->
                            <input
                                type="text"
                                class="form-control form-control-lg ps-5 pe-5 rounded-pill border-0 shadow"
                                name="location"
                                id="txtlocation"
                                value="{{ $lastaddress }}"
                                placeholder="{{ __('Enter your street or address') }}"
                                required
                            >

                            <!-- Icon inside input -->
                            <i class="fas fa-map-marker-alt position-absolute top-50 start-0 translate-middle-y ms-4"></i>

                            <!-- Button to detect current location -->
                            <button
                                type="button"
                                class="btn border-0 position-absolute top-50 end-0 translate-middle-y rounded-circle d-flex align-items-center justify-content-center me-2"
                                id="search_location"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="{{ __('Get my current location') }}"
                                style="width: 40px; height: 40px; background-color: #20B2AA;"
                            >
                                <i class="fas fa-crosshairs text-white" id="locationIcon"></i>
                            </button>

                            <!-- Validation feedback -->
                            @if ($errors->has('location'))
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $errors->first('location') }}</strong>
                                </span>
                            @endif
                        </div>

                        <!-- Hidden field -->
                        <input type="hidden" name="expedition" id="expedition" value="">

                        <!-- Delivery / Pickup buttons -->
                        <div class="mt-3 text-center">
                            <button type="submit" class="btn btn-lg px-4 py-2 rounded-pill me-2 border-0" id="delivery" style="background-color: #20B2AA; color: white;">
                                {{ __('Delivery') }}
                            </button>
                            <span class="text-white">{{ __('or') }}</span>
                            <button type="submit" class="btn btn-lg px-4 py-2 rounded-pill ms-2 border-0" id="pickup" style="background-color: #20B2AA; color: white;">
                                {{ __('Pickup') }}
                            </button>
                        </div>
                    </form>
                    @endif

                    <div class="row mt-5 pt-5">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card feature-card h-100 border-0 shadow-sm rounded-4">
                                <div class="card-body text-center d-flex flex-column justify-content-center">
                                    <div class="mb-4">
                                        <i class="fas fa-shield-alt fa-4x" style="color: var(--primary-teal);"></i>
                                    </div>
                                    <h4 class="card-title fw-bold text-dark">100% to Restaurants</h4>
                                    <p class="card-text text-dark">Restaurants keep every penny of your order value.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card feature-card h-100 border-0 shadow-sm rounded-4">
                                <div class="card-body text-center d-flex flex-column justify-content-center">
                                    <div class="mb-4">
                                        <i class="far fa-clock fa-4x" style="color: var(--primary-teal);"></i>
                                    </div>
                                    <h4 class="card-title fw-bold text-dark">Fast Delivery</h4>
                                    <p class="card-text text-dark">Quick delivery from your favorite local spots.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card feature-card h-100 border-0 shadow-sm rounded-4">
                                <div class="card-body text-center d-flex flex-column justify-content-center">
                                    <div class="mb-4">
                                        <i class="fas fa-utensils fa-4x" style="color: var(--primary-teal);"></i>
                                    </div>
                                    <h4 class="card-title fw-bold text-dark">Local Favorites</h4>
                                    <p class="card-text text-dark">Discover amazing restaurants in your neighborhood.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- Growth Partner Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="display-4 fw-bold text-center mb-4">
            Become a <span style="color: #20B2AA;">Growth Partner</span>
            <i class="fas fa-arrow-trend-up ms-2" style="color: #20B2AA;"></i>
        </h2>
        <p class="lead text-center text-muted mb-5 mx-auto" style="max-width: 600px;">
            Earn unlimited income by helping restaurants switch to a better delivery platform
        </p>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card growth-card h-100 border shadow-sm rounded-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; background-color: #20B2AA;">
                                <i class="fas fa-dollar-sign fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="card-title fw-bold text-dark">Unlimited Earnings</h4>
                        <p class="card-text text-dark">Start earning from every restaurant, the bigger the more you make!</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card growth-card h-100 border shadow-sm rounded-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; background-color: #20B2AA;">
                                <i class="fas fa-ribbon fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="card-title fw-bold text-dark">Easy Sell</h4>
                        <p class="card-text text-dark">We charge 12-18% vs competitors' 20-30%. Restaurants save thousands monthly.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card growth-card h-100 border shadow-sm rounded-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; background-color: #20B2AA;">
                                <i class="fas fa-users fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="card-title fw-bold text-dark">Full Support</h4>
                        <p class="card-text text-dark">Get sales materials, training, and dedicated support to close more deals.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

   <!-- Why Restaurants Choose Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="card border shadow-sm rounded-4">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h3 class="display-5 fw-bold mb-4">Why Restaurants Choose EatzHub</h3>
                        <ul class="list-unstyled">
                            <li class="mb-3"><i class="fas fa-check me-2" style="color: #20B2AA;"></i> Save 40-60% on fees: 17-18% vs 20-30% competitors charge</li>
                            <li class="mb-3"><i class="fas fa-check me-2" style="color: #20B2AA;"></i> Keep more profit: A $50 order saves them $4-6 instantly</li>
                            <li class="mb-3"><i class="fas fa-check me-2" style="color: #20B2AA;"></i> No hidden fees: Transparent pricing, no surprises</li>
                            <li class="mb-3"><i class="fas fa-check me-2" style="color: #20B2AA;"></i> Easy switch: We handle the entire onboarding process</li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-white rounded-4 p-5 text-center" style="background-color: #20B2AA;">
                            <h4 class="fw-bold mb-3">Start earning from every restaurant, the bigger the more you make!</h4>
                            <p class="mb-4">Earn Recurring monthly commission!</p>
                            <button class="btn btn-light btn-lg rounded-pill px-4 py-2 fw-bold" style="color: #20B2AA;">Apply Now - It's Free</button>
                            <p class="mt-3 small">Join hundreds of partners earning with EatzHub</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

   <!-- Top Rated Near You Section -->
@foreach ($sections as $section)
<section class="py-5 text-white" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'); background-size: cover; background-position: center;">
    <div class="container">
        <!-- Section Header -->
        <div class="row align-items-center mb-4">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold">
                    {{ $section['title'] ?? __('Top Rated Near You') }}
                </h2>

                @isset($section['super_title'])
                    <p class="lead">
                        {{ $section['super_title'] }}
                    </p>
                @else
                    <p class="lead">
                        {{ __('Highly rated restaurants near you') }}
                    </p>
                @endisset
            </div>

            <div class="col-lg-6 text-lg-end">
                <a href="{{ route('front') }}" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                    {{ __('View All') }}
                </a>
            </div>
        </div>

        <!-- Restaurant Cards -->
        <div class="row">
            @isset($section['restorants'])
                @forelse ($section['restorants'] as $restorant)
                    <?php $link = route('vendor', ['alias' => $restorant->alias]); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card restaurant-card h-100 border-0 shadow rounded-4">
                            <div class="card-img-top position-relative" style="height: 220px; background-image: url('{{ $restorant->logom ?? config('global.restorant_details_image') }}'); background-size: cover; background-position: center;">
                                <div class="position-absolute top-0 end-0 m-3 bg-white rounded-pill px-3 py-1 d-flex align-items-center">
                                    <i class="fas fa-star text-warning me-1"></i>
                                    {{ number_format($restorant->averageRating, 1, '.', ',') }}
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="fw-bold text-uppercase small mb-2" style="color: #20B2AA;">
                                    {{ optional($restorant->systemcategories->first())->name ?? __('Various cuisines') }}
                                </div>

                                <h5 class="card-title">
                                    <a class="text-decoration-none text-dark" href="{{ $link }}">{{ $restorant->name }}</a>
                                </h5>

                                <p class="card-text text-muted">
                                    {{ Str::limit($restorant->description, 120, '...') }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="fw-bold" style="color: #20B2AA;">
                                        {{ __('Minimum:') }} @money($restorant->minimum, config('settings.cashier_currency'), config('settings.do_convertion'))
                                    </span>

                                    <span class="d-flex align-items-center" style="color: #20B2AA;">
                                        <i class="fas fa-clock me-1" style="color: #20B2AA;"></i>
                                        {{ rand(15, 45) }}–{{ rand(30, 60) }} min
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <p class="text-muted mb-0">{{ __('Hmmm... Nothing found!') }}</p>
                    </div>
                @endforelse
            @endisset

            <!-- Dynamic Cities -->
            @isset($section['cities'])
                @foreach ($section['cities'] as $city)
                    <?php $link = route('show.stores', ['city' => $city->alias]); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card restaurant-card h-100 border-0 shadow rounded-4">
                            <div class="card-img-top" style="height: 220px; background-image: url('{{ $city->logo ?? config('global.restorant_details_image') }}'); background-size: cover; background-position: center;"></div>

                            <div class="card-body">
                                <div class="fw-bold text-uppercase small mb-2" style="color: #20B2AA;">{{ __('City') }}</div>

                                <h5 class="card-title">
                                    <a class="text-decoration-none" href="{{ $link }}" style="color: #20B2AA;">{{ $city->name }}</a>
                                </h5>

                                <p class="card-text text-muted">
                                    {{ __('Discover restaurants and cuisines in') }} {{ $city->name }}
                                </p>

                                <div class="mt-auto">
                                    <a href="{{ $link }}" class="btn btn-sm rounded-pill" style="background-color: #20B2AA; color: white; border: none;">
                                        {{ __('View Restaurants') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endisset
        </div>
    </div>
</section>
@endforeach

    <!-- Ready to Support Section -->
    <section class="support-section py-5 text-white text-center">
        <div class="container">
            <h2 class="display-4 fw-bold mb-4">Ready to Start Earning?</h2>
            <p class="display-6 fw-bold mb-3">Start earning from every restaurant, the bigger the more you make!</p>
            <p class="fs-4 fw-semibold mb-4">Earn Recurring monthly commission!</p>
            <button class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold mb-3">Apply Now - It's Free</button>
            <p class="mb-0">Join hundreds of partners earning with EatzHub</p>
        </div>
    </section>

    <!-- Footer -->
@include('layouts.footers.guest_new')


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const searchLocationBtn = document.getElementById('search_location');
    const locationIcon = document.getElementById('locationIcon');
    const txtLocation = document.getElementById('txtlocation');
    const expedition = document.getElementById('expedition');
    const deliveryBtn = document.getElementById('delivery');
    const pickupBtn = document.getElementById('pickup');

    // Set expedition type
    deliveryBtn.addEventListener('click', function() {
        expedition.value = 'delivery';
    });

    pickupBtn.addEventListener('click', function() {
        expedition.value = 'pickup';
    });

    // Location detection functionality
    searchLocationBtn.addEventListener('click', function() {
        // Show processing state
        locationIcon.className = 'fas fa-spinner fa-spin text-white';
        txtLocation.placeholder = 'Detecting your location...';
        txtLocation.value = '';

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                // Success callback
                function(position) {
                    txtLocation.placeholder = 'Getting your address...';
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    // Reverse geocoding to get address from coordinates
                    getAddressFromCoordinates(latitude, longitude);
                },
                // Error callback
                function(error) {
                    console.error('Error getting location:', error);

                    let errorMessage = 'Unable to detect location';

                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = 'Please allow location access in browser settings';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = 'Location services unavailable';
                            break;
                        case error.TIMEOUT:
                            errorMessage = 'Location detection took too long';
                            break;
                        default:
                            errorMessage = 'Error detecting location';
                            break;
                    }

                    // Show error in input temporarily
                    txtLocation.placeholder = errorMessage;
                    setTimeout(() => {
                        resetLocationUI();
                        txtLocation.placeholder = "{{ __('Enter your street or address') }}";
                    }, 3000);
                },
                // Enhanced options for better compatibility
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 60000
                }
            );
        } else {
            txtLocation.placeholder = 'Your browser does not support location detection';
            setTimeout(() => {
                resetLocationUI();
                txtLocation.placeholder = "{{ __('Enter your street or address') }}";
            }, 3000);
        }
    });

    function getAddressFromCoordinates(lat, lng) {
        // Using OpenStreetMap Nominatim API
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data && data.display_name) {
                    // Format address to be more user-friendly
                    const formattedAddress = formatAddress(data);
                    txtLocation.value = formattedAddress;
                    txtLocation.placeholder = "{{ __('Enter your street or address') }}";

                    // Show success state briefly
                    locationIcon.className = 'fas fa-check text-white';
                    setTimeout(() => {
                        resetLocationUI();
                    }, 2000);
                } else {
                    throw new Error('No address found');
                }
            })
            .catch(error => {
                console.error('Error getting address:', error);
                // Fallback: show coordinates if address lookup fails
                txtLocation.value = `Near ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                txtLocation.placeholder = "{{ __('Enter your street or address') }}";
                resetLocationUI();
            });
    }

    function formatAddress(data) {
        // Create a more readable address format
        const address = data.address;
        let formatted = '';

        if (address.road) {
            formatted += address.road;
            if (address.house_number) {
                formatted += ` ${address.house_number}`;
            }
        }

        if (address.city || address.town || address.village) {
            if (formatted) formatted += ', ';
            formatted += address.city || address.town || address.village;
        }

        if (address.state) {
            if (formatted) formatted += ', ';
            formatted += address.state;
        }

        return formatted || data.display_name;
    }

    function resetLocationUI() {
        locationIcon.className = 'fas fa-crosshairs text-white';
    }

    // Enable Bootstrap tooltips
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});
</script>
</body>
</html>
