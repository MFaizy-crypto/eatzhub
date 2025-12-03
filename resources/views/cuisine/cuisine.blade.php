@extends('layouts.front', ['class' => ''])

@section('content')

<body>

    <!-- Dynamic Cuisine Hero Section -->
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
                   <h1 style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; color: #2C3E50; margin-bottom: 1rem;">
    {{ $cuisine }} Restaurants
</h1>
<p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d; margin-bottom: 1.5rem;">
    @php
        $descriptions = [
            'Italian' => 'Authentic pasta, pizza, and traditional Italian dishes',
            'Mexican' => 'Tacos, burritos, and vibrant Mexican flavors',
            'Indian' => 'Spicy curries, biryanis, and traditional Indian cuisine',
            'American' => 'Burgers, steaks, and classic American favorites',
            'Chinese' => 'Noodles, fried rice, and authentic Chinese dishes',
            'Japanese' => 'Sushi, ramen, and traditional Japanese cuisine',
            'Fast Food' => 'Quick bites, burgers, and fast food favorites',
            'Desserts' => 'Sweet treats, ice cream, and delicious desserts',
            'Cafe / Coffee' => 'Coffee, tea, and cozy cafe atmosphere'
        ];
        echo $descriptions[$cuisine] ?? 'Discover amazing restaurants and delicious food';
    @endphp
</p>

                    <!-- Centered CTA -->
                    <a href="#restaurants" class="btn btn-lg rounded-pill px-5 py-3 fw-bold text-white mb-5" style="background-color: #20B2AA; border: none;">
                        View {{ $cuisine }} Restaurants
                    </a>

                    <!-- Dynamic Icon -->
                    <div class="text-center">
                        @php
                            $icons = [
                                'Italian' => 'fa-pizza-slice',
                                'Mexican' => 'fa-taco',
                                'Indian' => 'fa-utensils',
                                'American' => 'fa-hamburger',
                                'Chinese' => 'fa-bowl-rice',
                                'Japanese' => 'fa-fish',
                                'Fast Food' => 'fa-hotdog',
                                'Desserts' => 'fa-ice-cream',
                                'Cafe / Coffee' => 'fa-coffee'
                            ];
                            $icon = $icons[$cuisine] ?? 'fa-utensils';
                        @endphp
                        <i class="fas {{ $icon }} fa-5x mb-3" style="color: #20B2AA;"></i>
                        <h4 class="fw-bold text-dark">{{ $cuisine }} Cuisine</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Cuisine Section -->
    <section class="py-5 position-relative" style="background-color: white;" id="restaurants">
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
                        {{ $cuisine }} Restaurants
                    </h2>
                    <p class="lead text-muted">
                        @php
                            echo $descriptions[$cuisine] ?? 'Discover amazing restaurants and delicious food';
                        @endphp
                    </p>
                </div>
                <div style="flex: 0 0 50%; max-width: 50%; text-align: right; padding-right: 15px; padding-left: 15px;">
    <span style="background-color: #20B2AA; color: white; border-radius: 50rem; padding: 0.5rem 1rem; font-family: 'Poppins', sans-serif; font-size: 1.1rem; font-weight: 500;">
        {{ count($restaurants) }} Restaurants Found
    </span>
</div>
            </div>

            <!-- Dynamic Restaurant Cards -->
            <div class="row">
                @forelse($restaurants as $restaurant)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card restaurant-card h-100 border-0 shadow rounded-4">
                        <div class="card-img-top position-relative" style="height: 220px; background-image: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'); background-size: cover; background-position: center;">
                            <div class="position-absolute top-0 end-0 m-3 bg-white rounded-pill px-3 py-1 d-flex align-items-center">
                                <i class="fas fa-star text-warning me-1"></i>
                                @php echo number_format(rand(35, 50)/10, 1); @endphp
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="fw-bold text-uppercase small mb-2" style="color: #20B2AA;">
                                {{ $cuisine }} •
                                @php
                                    $categories = [
                                        'Italian' => ['Pizza', 'Pasta', 'Seafood'],
                                        'Mexican' => ['Tacos', 'Burritos', 'Quesadillas'],
                                        'Indian' => ['Curry', 'Biryani', 'Tandoori'],
                                        'American' => ['Burgers', 'Steak', 'BBQ'],
                                        'Chinese' => ['Noodles', 'Fried Rice', 'Dim Sum'],
                                        'Japanese' => ['Sushi', 'Ramen', 'Tempura'],
                                        'Fast Food' => ['Burgers', 'Fries', 'Shakes'],
                                        'Desserts' => ['Ice Cream', 'Cakes', 'Pastries'],
                                        'Cafe / Coffee' => ['Coffee', 'Tea', 'Sandwiches']
                                    ];
                                    echo implode(' • ', array_slice($categories[$cuisine] ?? ['Various'], 0, 2));
                                @endphp
                            </div>
                            <h5 class="card-title">
                                <a class="text-decoration-none text-dark" href="#">{{ $restaurant }}</a>
                            </h5>
                            <p class="card-text text-muted">
                                @php
                                    $descriptions = [
                                        'Italian' => 'Authentic Italian cuisine with fresh ingredients and traditional recipes.',
                                        'Mexican' => 'Vibrant Mexican flavors with authentic spices and fresh ingredients.',
                                        'Indian' => 'Traditional Indian dishes with aromatic spices and rich flavors.',
                                        'American' => 'Classic American favorites made with quality ingredients.',
                                        'Chinese' => 'Authentic Chinese cuisine with traditional cooking methods.',
                                        'Japanese' => 'Traditional Japanese dishes with fresh ingredients and precise preparation.',
                                        'Fast Food' => 'Quick and delicious fast food options for every craving.',
                                        'Desserts' => 'Sweet treats and desserts made with the finest ingredients.',
                                        'Cafe / Coffee' => 'Cozy atmosphere with quality coffee and light bites.'
                                    ];
                                    echo $descriptions[$cuisine] ?? 'Delicious food and great service await you.';
                                @endphp
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold" style="color: #20B2AA;">
                                    Minimum: $@php echo rand(10, 25); @endphp.00
                                </span>
                                <span class="d-flex align-items-center" style="color: #20B2AA;">
                                    <i class="fas fa-clock me-1" style="color: #20B2AA;"></i>
                                    @php echo rand(20, 35); @endphp-@php echo rand(40, 60); @endphp min
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-utensils fa-4x mb-3" style="color: #20B2AA;"></i>
                    <h3 class="text-muted">No restaurants found for {{ $cuisine }} cuisine</h3>
                    <p class="text-muted">Check back later for new {{ $cuisine }} restaurants in your area.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); padding: 5rem 0; color: white; text-align: center; box-shadow: 0 10px 30px rgba(32, 178, 170, 0.3);">
        <div style="max-width: 1140px; margin: 0 auto; padding: 0 15px;">
            <h2 style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1); color: #FFFFFF !important;">
                Ready to Start Earning?
            </h2>
            <p style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem; line-height: 1.3;">
                Start earning from every restaurant, the bigger the more you make!
            </p>
            <p style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; font-weight: 600; margin-bottom: 2rem; opacity: 0.95;">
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
