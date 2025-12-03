@extends('layouts.front', ['class' => ''])

@section('content')
<style>
    @media (max-width: 768px) {
        .hero-text { font-size: 3rem !important; margin-top: 3rem !important; }
        .hero-brand { font-size: 3.5rem !important; }
        .growth-title { font-size: 2rem !important; }
        .support-title { font-size: 2rem !important; }
        .support-subtitle { font-size: 1.5rem !important; }
        .support-text { font-size: 1.1rem !important; }
    }
</style>
<body>


    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center justify-content-center text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12">
                    <h1 class="display-1 fw-bold mt-5">
                        <span class="d-block hero-text" style="font-family: 'Poppins', sans-serif; font-weight: 700 !important; font-size: 5rem; color: #FFFFFF !important; margin-top:7rem;">Welcome To</span>
                        <span class="d-block hero-brand" style="font-family: 'Poppins', sans-serif; font-weight: 700 !important; font-size: 5rem; color: var(--primary-teal) !important; text-shadow: 0 0 10px rgba(32, 178, 170, 0.8), 0 0 20px rgba(32, 178, 170, 0.6), 0 0 30px rgba(32, 178, 170, 0.4);">EatzHub</span>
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
                                required>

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
                                style="width: 40px; height: 40px; background-color: #20B2AA;">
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
                <h2 class="growth-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700 !important; text-align: center; margin-bottom: 1.5rem;">
            Become a <span style="color: #20B2AA;">Growth Partner</span>
            <i class="fas fa-arrow-trend-up ms-2" style="color: #20B2AA;"></i>
            </h2>
            <p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; font-weight: 300; text-align: center; color: #6c757d; margin-bottom: 3rem; max-width: 600px; margin-left: auto; margin-right: auto;">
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
                        <div class="col-lg-6 mt-4 mt-lg-0">
                            <div style="background-color: #20B2AA; color: white; border-radius: 1rem; padding: 3rem; text-align: center;">
                                <h4 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: #FFFFFF !important; margin-bottom: 1rem; font-size: 1.5rem; line-height: 1.3;">
                                    Start earning from every restaurant, the bigger the more you make!
                                </h4>
                                <p style="font-family: 'Poppins', sans-serif; margin-bottom: 1.5rem; font-size: 1.1rem; opacity: 0.9; color: #FFFFFF !important;">
                                    Earn Recurring monthly commission!
                                </p>
                                <button style="background-color: white; color: #20B2AA; border: none; border-radius: 50rem; padding: 0.75rem 2rem; font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease;">
                                    Apply Now - It's Free
                                </button>
                                <p style="font-family: 'Poppins', sans-serif; margin-top: 1rem; font-size: 0.875rem; opacity: 0.8; color: #FFFFFF !important;">
                                    Join hundreds of partners earning with EatzHub
                                </p>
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
                    <h2 class="display-5 fw-bold" style="color: #FFFFFF">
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
                    <a href="{{ route('front') }}"
                    style="display: inline-block; background-color: #FFFFFF; color: #000000; border: none; border-radius: 50rem; padding: 0.75rem 2rem; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.3s ease;">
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
                    <div class="card restaurant-card h-100 border-0 shadow rounded-4 position-relative">

                        <a href="{{ $link }}" class="stretched-link"></a>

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

@section('js')
    <script>
    "use strict";
    var IsplaceChange = false;
    $(document).ready(function () {
        var input = document.getElementById('txtlocation');

        $("#txtlocation").keydown(function () {
            IsplaceChange = false;
        });

        $("#btnsubmit").on("click",function () {

            if (IsplaceChange == false) {
                $("#txtlocation").val('');
                alert("please Enter valid location");
            }
            else {
                alert($("#txtlocation").val());
            }

        });

        $(".btn_delivery_pickup").on('click',function() {
            var value = $(this).attr('id');
            $('#expedition').val(value);
        });

        $("#expedition_toggle").on('change', function() {
            var value;
            if ($(this).is(':checked')) { value = "pickup" } else { value = "delivery" }

            $('#expedition').val(value);
            document.getElementById('theQuryForm').submit();
        });

        $('#blogCarousel').carousel({
            interval: 5000
        });

        $("#search_location").on("click",function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var pos = { lat: position.coords.latitude, lng: position.coords.longitude };

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type:'POST',
                        url: '/search/location',
                        dataType: 'json',
                        data: {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        },
                        success:function(response){
                            if(response.status){
                                $("#txtlocation").val(response.data.formatted_address);
                            }
                        }, error: function (response) {
                        }
                    })
                    }, function() {

                    });
                }
        });
    });
</script>
@endsection
