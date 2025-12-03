<!--html template-->
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="WMnSoO2kCJ8ZpYj7hAEgc7FO-Y34TefsCatxkQvnMBc" />

    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo/favicon_transparent.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo/favicon_transparent.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon_transparent.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logo/favicon_transparent.png') }}">
    <meta name="theme-color" content="#ffffff">


    @yield('extrameta')
    <title>{{ config('global.site_name','FoodTiger') }}</title>

    @notifyCss

    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="{{ asset('argonfront') }}/css/font-awesome.css" rel="stylesheet" />
    <link href="{{ asset('argonfront') }}/css/nucleo-svg.css" rel="stylesheet" />
    <link href="{{ asset('argonfront') }}/css/nucleo-icons.css" rel="stylesheet">

    <!-- Using for Front Color new desing  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Close for Front new design  -->

    @notifyCss

    <!-- CSS Files -->
    <link href="{{ asset('argonfront') }}/css/argon-design-system.min.css?v=1.4.0" rel="stylesheet" />

    <!-- Custom CSS -->
    <link type="text/css" href="{{ asset('custom') }}/css/custom.css" rel="stylesheet">

    <!-- Select2 -->
    <link type="text/css" href="{{ asset('custom') }}/css/select2.min.css" rel="stylesheet">



    <!-- Global site tag (gtag.js) - Google Analytics -->
    @if (config('settings.google_analytics'))
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo config('settings.google_analytics'); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', '<?php echo config('settings.google_analytics'); ?>');
        </script>
    @endif

  @include('googletagmanager::head')
  @yield('head')
  @include('layouts.rtl')



<!-- Custom CSS defined by admin -->
@if(\Request::route()->getName() != "vendor")
  <link type="text/css" href="{{ asset('byadmin') }}/front.css" rel="stylesheet">
@else
  <link type="text/css" href="{{ asset('byadmin') }}/frontmenu.css" rel="stylesheet">
@endif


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

<body class="">
    @include('googletagmanager::body')
    @auth()
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth



    <!-- Navbar -->
    @if(config('app.isft'))
        @include('layouts.menu.top')
    @else
        @include('layouts.menu.top_justlogo')
    @endif

    <!-- End Navbar -->
    <div class="wrapper">
        @yield('content')
        @include('layouts.navbars.cartSideMenu')
        @include('layouts.footers.guest_new')
        @if(request()->get('location') )
            @include('layouts.headers.modallocation')
        @endif
    </div>

    <!--   Core JS Files   -->
    <script src="{{ asset('argonfront') }}/js/core/jquery.min.js" type="text/javascript"></script>
    <script src="{{ asset('argonfront') }}/js/core/popper.min.js" type="text/javascript"></script>
    <script src="{{ asset('argonfront') }}/js/core/bootstrap.min.js" type="text/javascript"></script>
    <script src="{{ asset('argonfront') }}/js/plugins/perfect-scrollbar.jquery.min.js"></script>

    <!--  Plugin for Switches, full documentation here: http://www.jque.re/plugins/version3/bootstrap.switch/ -->
    <script src="{{ asset('argonfront') }}/js/plugins/bootstrap-switch.js"></script>

    <!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
    <script src="{{ asset('argonfront') }}/js/plugins/nouislider.min.js" type="text/javascript"></script>
    <script src="{{ asset('argonfront') }}/js/plugins/moment.min.js"></script>

    <script src="{{ asset('argonfront') }}/js/plugins/datetimepicker.js" type="text/javascript"></script>
    <script src="{{ asset('argonfront') }}/js/plugins/bootstrap-datepicker.min.js"></script>

    <!-- Control Center for Argon UI Kit: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('argonfront') }}/js/argon-design-system.js?v=1.2.0" type="text/javascript"></script>

    <!-- For New Design  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- For New Design -->
   <!-- Import Vue -->
   <script src="{{ asset('vendor') }}/vue/vue.js"></script>
   <!-- Import AXIOS --->
   <script src="{{ asset('vendor') }}/axios/axios.min.js"></script>

    <!-- Add to Cart   -->
    <script>
        var LOCALE="<?php echo  App::getLocale() ?>";
        var CASHIER_CURRENCY = "<?php echo  config('settings.cashier_currency') ?>";
        var USER_ID = '{{  auth()->user()&&auth()->user()?auth()->user()->id:"" }}';
        var PUSHER_APP_KEY = "{{ config('broadcasting.connections.pusher.key') }}";
        var PUSHER_APP_CLUSTER = "{{ config('broadcasting.connections.pusher.options.cluster') }}";
    </script>
    <script src="{{ asset('custom') }}/js/cartFunctions.js"></script>


    <!-- Cart custom sidemenu -->
    <script src="{{ asset('custom') }}/js/cartSideMenu.js"></script>

    <!-- Notify JS -->
    <script src="{{ asset('custom') }}/js/notify.min.js"></script>

     <!-- SELECT2 -->
     <script src="{{ asset('custom') }}/js/select2.js"></script>
     <script src="{{ asset('vendor') }}/select2/select2.min.js"></script>

    <!-- All in one -->
    <script src="{{ asset('custom') }}/js/js.js?id={{ config('config.version')}}"></script>




     <!-- Google Map -->
     <script async defer src="https://maps.googleapis.com/maps/api/js?libraries=geometry,drawing&key=<?php echo config('settings.google_maps_api_key'); ?>&libraries=places&callback=js.initializeGoogle"></script>

    @if(strlen( config('broadcasting.connections.pusher.app_id'))>2)
        <!-- Pusher -->
        <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
        <script src="{{ asset('custom') }}/js/pusher.js"></script>
    @endif

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    @yield('js')

    @notifyJs

    <!-- Custom JS defined by admin -->
    @if(\Request::route()->getName() != "vendor")
        <?php echo file_get_contents(base_path('public/byadmin/front.js')) ?>
    @else
        <?php echo file_get_contents(base_path('public/byadmin/frontmenu.js')) ?>
    @endif

    <script>
        window.translations = {!! Cache::get('translations'.App::getLocale()) !!};
    </script>

   <!-- New Script -->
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

                            switch (error.code) {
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
                const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        });
    </script>

</body>

</html>
