@extends('layouts.front', ['class' => ''])

@section('content')
<style>
    .restaurant-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .restaurant-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    @media (max-width: 991px) {
        .hero-title { font-size: 3rem !important; }
        .hero-desc { font-size: 1.15rem !important; }
        .support-title { font-size: 3rem !important; }
        .support-subtitle { font-size: 2rem !important; }
        .support-text { font-size: 1.3rem !important; }
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 2.5rem !important; }
        .hero-desc { font-size: 1.1rem !important; }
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
                <div class="col-lg-8">
                    <!-- Main Heading -->
                    <!-- Main Heading -->
                    <h1 class="hero-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; color: #2C3E50; margin-bottom: 1rem;">
                        Food delivery in<br>
                        <span style="color: #20B2AA;">{{ $cityName }}</span>
                    </h1>

                    <!-- Description -->
                    <!-- Description -->
                    <p class="hero-desc" style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d; margin-bottom: 3rem;">
                        @if(isset($cityData) && $cityData->description)
                            {{ $cityData->description }}
                        @else
                            Discover amazing restaurants in {{ $cityName }}
                        @endif
                    </p>

                    <!-- Features List -->
                    <div class="row justify-content-center mb-5">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-utensils fa-2x me-3" style="color: #20B2AA;"></i>
                                <div class="text-start">
                                    <div class="h5 mb-0 fw-bold">{{ $restorants->count() }}+ Restaurants</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-clock fa-2x me-3" style="color: #20B2AA;"></i>
                                <div class="text-start">
                                    <div class="h5 mb-0 fw-bold">30 min average</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-truck fa-2x me-3" style="color: #20B2AA;"></i>
                                <div class="text-start">
                                    <div class="h5 mb-0 fw-bold">City-wide delivery</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Restaurants Section -->
    <section class="py-5 position-relative" style="background-color: white;">
        <!-- Background Image Layer -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        "></div>

        <div class="container position-relative" style="z-index: 1;">
            <!-- Section Header -->
            <div class="row align-items-center mb-4">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-dark">
                        <span style="color: #20B2AA;">{{ $cityName }}</span> Restaurants
                    </h2>
                    <p class="lead text-muted">
                        @if($restorants->count() > 0)
                            Found {{ $restorants->count() }} restaurant(s) in {{ $cityName }}
                        @else
                            Exploring restaurants in {{ $cityName }}
                        @endif
                    </p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    @if($restorants->count() > 0)
                    <div class="bg-light rounded-pill px-4 py-2 d-inline-flex align-items-center">
                        <i class="fas fa-filter me-2" style="color: #20B2AA;"></i>
                        <span class="fw-semibold">{{ $restorants->count() }} Results</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Restaurant Cards -->
            @if($restorants->count() > 0)
            <div class="row">
                @foreach($restorants as $restaurant)
                <?php
                    $link = route('vendor', ['alias' => $restaurant->alias ?? $restaurant->subdomain]);
                    $image = $restaurant->logom ?? $restaurant->logo ?? config('global.restorant_details_image');
                    $rating = isset($restaurant->averageRating) ? number_format($restaurant->averageRating, 1, '.', ',') : '4.5';
                    $category = optional($restaurant->systemcategories->first())->name ?? __('Various cuisines');
                    $description = $restaurant->description ? Str::limit($restaurant->description, 120, '...') : 'Delicious food and great service.';
                    $minimum = isset($restaurant->minimum) ? money($restaurant->minimum, config('settings.cashier_currency'), config('settings.do_convertion')) : '$15.00';
                ?>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card restaurant-card h-100 border-0 shadow rounded-4">
                        <div class="card-img-top position-relative" style="height: 220px; background-image: url('{{ $image }}'); background-size: cover; background-position: center;">
                            <div class="position-absolute top-0 end-0 m-3 bg-white rounded-pill px-3 py-1 d-flex align-items-center">
                                <i class="fas fa-star text-warning me-1"></i>
                                {{ $rating }}
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="fw-bold text-uppercase small mb-2" style="color: #20B2AA;">
                                {{ $category }}
                            </div>

                            <h5 class="card-title">
                                <a class="text-decoration-none text-dark" href="{{ $link }}">{{ $restaurant->name }}</a>
                            </h5>

                            <p class="card-text text-muted">
                                {{ $description }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold" style="color: #20B2AA;">
                                    {{ __('Minimum:') }} {{ $minimum }}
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
                <h4 class="text-muted">No restaurants found in {{ $cityName }}</h4>
                <p class="text-muted">We're constantly adding new restaurants. Check back soon!</p>
                <a href="{{ url('/') }}" class="btn rounded-pill text-white mt-3" style="background-color: #20B2AA; border: none;">
                    <i class="fas fa-home me-2"></i>Back to Home
                </a>
            </div>
            @endif
        </div>
    </section>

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
</body>
@endsection
