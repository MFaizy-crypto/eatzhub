<style>
    .material-dropdown-parent {
        position: relative;
        min-height: 43px;
    }

    .material-dropdown-menu {
        display: none;
        position: absolute;
        left: 50%;
        top: 42px;
        min-width: 400px;
        max-width: 350px;
        transform: translateX(-50%);
        z-index: 1051;
        background: #fff !important;
        border-radius: 11px;
        border: 1.5px solid #e2e6ea;
        box-shadow: 0 11px 36px rgba(19, 22, 24, 0.11), 0 2px 9px rgba(44, 62, 80, 0.07);
        padding: 12px 0 12px 0;
        animation: fadeIn .18s linear;
    }

    .material-dropdown-parent:hover .material-dropdown-menu,
    .material-dropdown-parent:focus-within .material-dropdown-menu {
        display: block;
    }

    .nav-link,
    .dropdown-item-material,
    .dropdown-item-material * {
        text-decoration: none !important;
    }

    .dropdown-item-material {
        display: flex;
        align-items: flex-start;
        /* gap: 0.8rem; have */
        color: #273141;
        background: transparent !important;
        padding: 13px 22px 13px 19px;
        margin: 3px 8px;
        border-radius: 7px;
        font-size: 1.065rem;
        transition: background 0.11s, color 0.11s;
        font-weight: 500;
        line-height: 1.34;
    }

    .menu-no-underline {
        text-decoration: none !important;
    }

    .dropdown-item-material small,
    .dropdown-item-material .text-muted {
        color: #6c757d !important;
        margin-top: 2px;
        display: block;
    }

    .dropdown-item-material i {
        min-width: 22px;
        color: #20b2aa;
    }

    .dropdown-item-material:focus,
    .dropdown-item-material:hover {
        background: #20b2aa !important;
        color: #f6fafd !important;
        text-decoration: none !important;
    }

    .dropdown-item-material:focus i,
    .dropdown-item-material:hover i {
        color: #f6fafd;
    }

    .material-dropdown-menu:before {
        content: '';
        display: block;
        position: absolute;
        left: 50%;
        top: -8.5px;
        transform: translateX(-50%);
        width: 16px;
        height: 16px;
        background: #fff;
        border: 1.5px solid #e2e6ea;
        border-bottom: none;
        border-radius: 3.5px 3.5px 0 0;
        box-shadow: 0 2px 11px 0 rgba(19, 22, 24, 0.07);
        z-index: 0;
        rotate: 45deg;
    }

    .nav-anim {
        transition: background 0.13s, color 0.13s;
        border-radius: 8px;
        padding-left: 7px !important;
        padding-right: 7px !important;
    }

    .material-dropdown-parent:hover>.nav-link,
    .material-dropdown-parent:focus-within>.nav-link {
        background: #20b2aa !important;
        color: #fff !important;
    }

    .material-dropdown-parent:hover>.nav-link i,
    .material-dropdown-parent:focus-within>.nav-link i {
        color: #fff !important;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(7px) scale(1.04);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width:950px) {
        .navbar .mx-2.flex-grow-1 {
            max-width: 130px;
        }
    }

    .discover-dropdown .dropdown-item-material:focus,
    .discover-dropdown .dropdown-item-material:hover,
    .discover-dropdown .dropdown-item-material.active {
        background: #20b2aa !important;
        color: #fff !important;
    }

    .discover-dropdown .dropdown-item-material:focus i,
    .discover-dropdown .dropdown-item-material:hover i,
    .discover-dropdown .dropdown-item-material.active i {
        color: #fff !important;
    }

    .discover-dropdown .dropdown-item-material:focus span,
    .discover-dropdown .dropdown-item-material:hover span,
    .discover-dropdown .dropdown-item-material.active span {
        color: #fff !important;
    }

    .discover-dropdown .dropdown-item-material:focus small,
    .discover-dropdown .dropdown-item-material:hover small {
        color: #fff !important;
    }

    .restaurants-dropdown .dropdown-item-material:focus small,
    .restaurants-dropdown .dropdown-item-material:hover small {
        color: #fff !important;
    }
</style>

<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm px-0" style="z-index:1041;min-height:62px;">
    <div class="container-fluid align-items-center" style="padding-left:1.5rem;padding-right:1.5rem;min-height:59px;">
        <!-- Logo+Tagline -->
        <!-- <div class="d-flex flex-column align-items-start me-4" style="min-width:170px;">
            <a href="/" class="text-decoration-none">
                <div class="d-flex align-items-center">
                    <div class="me-2 rounded-circle bg-white" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;border:3px solid #20b2aa;font-size:1.6rem;color:#20b2aa;font-weight:bold;">e</div>
                    <span class="navbar-brand m-0 p-0 fw-bold fs-4 lh-sm" style="color:#222;">EatzHub</span>
                </div>
                <div style="font-size:0.91rem;color:#21b2aa;font-weight:500;line-height:1.0;margin-left:2px;margin-top:0;">The Future of Food Delivery</div>
            </a>
        </div> -->
        <div class="d-flex flex-column align-items-start me-4" style="min-width:170px;">
            <a href="/" class="text-decoration-none">
                <div class="d-flex align-items-center">
                    <img src="/logo/eatzhub.png" alt="EatzHub Logo" class="me-2" style="height: 40px; width: auto;">
                </div>

            </a>
        </div>
        <!-- Search -->
        <form class="mx-2 flex-grow-1" style="max-width:315px;">
            <div class="position-relative w-100">
                <input type="text"
                    class="form-control ps-5 pe-4 py-2 rounded-pill"
                    style="background:#fcfcfc;border:1.7px solid #d6dadf;font-size:15px;"
                    placeholder="Enter delivery address"
                    id="deliveryAddress"
                    readonly>
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 pt-1"
                    style="color:#9ca5b0; cursor: pointer;"
                    id="getLocationBtn">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <button class="btn position-absolute top-50 end-0 translate-middle-y rounded-circle d-flex align-items-center justify-content-center me-1"
                        type="submit"
                        style="width:2.05rem;height:2.05rem;background:#20b2aa;color:#fff;border:none;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
        <!-- Main Menus -->
        <ul class="nav ms-2 me-auto align-items-center" style="gap:21px;min-height:59px;">
            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">Discover <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i></a>
                <div class="material-dropdown-menu discover-dropdown">
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="{{ route('explore.filter', 'top-near-you') }}">
                        <i class="far fa-star fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Top Near You</span><br>
                            <small class="text-muted">Highest rated restaurants in your area</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="{{ route('explore.filter', 'under-30-minutes') }}">
                        <i class="far fa-clock fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Under 30 Minutes</span><br>
                            <small class="text-muted">Quick delivery options</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="{{ route('explore.filter', 'new-on-eatzhub') }}">
                        <i class="fas fa-utensils fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">New on EatzHub</span><br>
                            <small class="text-muted">Recently joined restaurants</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="{{ route('explore.filter', 'deals') }}">
                        <i class="fas fa-tags fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Deals</span><br>
                            <small class="text-muted">Special offers and promotions</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="{{ route('explore.filter', 'group-orders') }}">
                        <i class="far fa-users fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Group Orders</span><br>
                            <small class="text-muted">Perfect for teams and families</small>
                        </div>
                    </a>
                </div>
            </li>
            <!-- <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">Cuisine <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i></a>
                <div class="material-dropdown-menu py-2">
                    <div class="container-fluid" style="min-width:330px;max-width:700px;">
                        <div class="row g-0">
                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍕</span>Italian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🌮</span>Mexican</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍛</span>Indian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍔</span>American</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍜</span>Korean</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥗</span>Greek</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥘</span>Spanish</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥙</span>Turkish</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍢</span>Moroccan</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍣</span>Peruvian</a>
                            </div>
                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍱</span>Chinese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍣</span>Japanese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍲</span>Thai</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥙</span>Mediterranean</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍲</span>Vietnamese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥖</span>French</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥙</span>Lebanese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍛</span>Ethiopian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🥓</span>Brazilian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center" href="#"><span style="font-size:1.25em;min-width:1.8em;">🍤</span>Caribbean</a>
                            </div>
                        </div>
                    </div>
                </div>
            </li> -->
            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">
                    Cuisine <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i>
                </a>
                <div class="material-dropdown-menu py-2">
                    <div class="container-fluid" style="min-width:330px;max-width:700px;">
                        <div class="row g-0">

                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'italian') }}"><span style="font-size:1.25em;min-width:1.8em;">🍕</span>Italian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'mexican') }}"><span style="font-size:1.25em;min-width:1.8em;">🌮</span>Mexican</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'indian') }}"><span style="font-size:1.25em;min-width:1.8em;">🍛</span>Indian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'american') }}"><span style="font-size:1.25em;min-width:1.8em;">🍔</span>American</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'korean') }}"><span style="font-size:1.25em;min-width:1.8em;">🍜</span>Korean</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'greek') }}"><span style="font-size:1.25em;min-width:1.8em;">🥗</span>Greek</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'spanish') }}"><span style="font-size:1.25em;min-width:1.8em;">🥘</span>Spanish</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'turkish') }}"><span style="font-size:1.25em;min-width:1.8em;">🥙</span>Turkish</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'moroccan') }}"><span style="font-size:1.25em;min-width:1.8em;">🍢</span>Moroccan</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'peruvian') }}"><span style="font-size:1.25em;min-width:1.8em;">🍣</span>Peruvian</a>
                            </div>

                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'chinese') }}"><span style="font-size:1.25em;min-width:1.8em;">🍱</span>Chinese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'japanese') }}"><span style="font-size:1.25em;min-width:1.8em;">🍣</span>Japanese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'thai') }}"><span style="font-size:1.25em;min-width:1.8em;">🍲</span>Thai</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'mediterranean') }}"><span style="font-size:1.25em;min-width:1.8em;">🥙</span>Mediterranean</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'vietnamese') }}"><span style="font-size:1.25em;min-width:1.8em;">🍲</span>Vietnamese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'french') }}"><span style="font-size:1.25em;min-width:1.8em;">🥖</span>French</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'lebanese') }}"><span style="font-size:1.25em;min-width:1.8em;">🥙</span>Lebanese</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'ethiopian') }}"><span style="font-size:1.25em;min-width:1.8em;">🍛</span>Ethiopian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'brazilian') }}"><span style="font-size:1.25em;min-width:1.8em;">🥓</span>Brazilian</a>
                                <a class="dropdown-item-material menu-no-underline d-flex align-items-center"
                                    href="{{ route('cuisine.cusines', 'caribbean') }}"><span style="font-size:1.25em;min-width:1.8em;">🍤</span>Caribbean</a>
                            </div>

                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">
                    Cities <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i>
                </a>

                <div class="material-dropdown-menu py-2">
                    <div class="container-fluid" style="min-width:330px;max-width:700px;">
                        <div class="row g-0">

                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'san-francisco') }}">San Francisco, CA</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'los-angeles') }}">Los Angeles, CA</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'seattle') }}">Seattle, WA</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'denver') }}">Denver, CO</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'miami') }}">Miami, FL</a>
                            </div>

                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'new-york') }}">New York, NY</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'chicago') }}">Chicago, IL</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'austin') }}">Austin, TX</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'portland') }}">Portland, OR</a>
                                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'boston') }}">Boston, MA</a>
                            </div>

                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item dropdown material-dropdown-parent restaurants-dropdown">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">Restaurants <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i></a>
                <div class="material-dropdown-menu py-2">
                    <a class="dropdown-item-material menu-no-underline d-block" href="{{ route('merchent.why-100-percent') }}">
                        <div class="fw-bold">Why Keep 100%</div>
                        <small class="text-muted">Learn about our zero-commission model</small>
                    </a>
                    <a class="dropdown-item-material menu-no-underline d-block" href="{{ route('merchent.pricing') }}">
                        <div class="fw-bold">Pricing</div>
                        <small class="text-muted">Transparent pricing with no hidden fees</small>
                    </a>
                    <!-- <a class="dropdown-item-material menu-no-underline d-block" href="#">
                        <div class="fw-bold">Onboard Now</div>
                        <small class="text-muted">Start your journey with EatzHub</small>
                    </a> -->
                    <a class="dropdown-item-material menu-no-underline d-block" href="{{ route('merchent.faq') }}">
                        <div class="fw-bold">FAQ</div>
                        <small class="text-muted">Common questions answered</small>
                    </a>
                </div>
            </li>
        </ul>
        <!-- Cart/Account modern buttons (right) -->
        <div class="d-flex align-items-center ms-1" style="gap:12px;">
            <a href="#" class="d-flex align-items-center px-3 py-1 border border-1 border-light rounded-3 bg-white fw-medium text-dark text-decoration-none shadow-none" style="font-size:1rem;min-width:75px;"><i class="fas fa-shopping-cart me-2"></i>Cart</a>
            <a href="#" class="d-flex align-items-center px-3 py-1 border border-1 border-light rounded-3 bg-white fw-medium text-dark text-decoration-none shadow-none" style="font-size:1rem;min-width:90px;"><i class="fas fa-user me-2"></i>Account</a>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const getLocationBtn = document.getElementById('getLocationBtn');
    const deliveryAddress = document.getElementById('deliveryAddress');

    getLocationBtn.addEventListener('click', function() {
        // Show processing state
        getLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        getLocationBtn.style.color = '#20b2aa';
        deliveryAddress.placeholder = 'Detecting your location...';
        deliveryAddress.value = '';

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                // Success callback
                function(position) {
                    deliveryAddress.placeholder = 'Getting address...';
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
                            errorMessage = 'Please allow location access';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = 'Location service unavailable';
                            break;
                        case error.TIMEOUT:
                            errorMessage = 'Location detection timeout';
                            break;
                        default:
                            errorMessage = 'Location service error';
                            break;
                    }

                    // Show error in input temporarily
                    deliveryAddress.placeholder = errorMessage;
                    setTimeout(() => {
                        resetLocationUI();
                        deliveryAddress.placeholder = 'Enter delivery address';
                    }, 3000);
                },
                // Enhanced options for better Apple device support
                {
                    enableHighAccuracy: true,
                    timeout: 15000, // Increased timeout for mobile devices
                    maximumAge: 60000
                }
            );
        } else {
            deliveryAddress.placeholder = 'Browser does not support location';
            setTimeout(() => {
                resetLocationUI();
                deliveryAddress.placeholder = 'Enter delivery address';
            }, 3000);
        }
    });

    function getAddressFromCoordinates(lat, lng) {
        // Using OpenStreetMap Nominatim API (works everywhere, no API key needed)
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
                    deliveryAddress.value = formattedAddress;
                    deliveryAddress.placeholder = 'Enter delivery address';

                    // Show success state briefly
                    getLocationBtn.innerHTML = '<i class="fas fa-check"></i>';
                    getLocationBtn.style.color = '#28a745';
                    setTimeout(resetLocationUI, 2000);
                } else {
                    throw new Error('No address found');
                }
            })
            .catch(error => {
                console.error('Error getting address:', error);
                // Fallback: show coordinates if address lookup fails
                deliveryAddress.value = `Near ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                deliveryAddress.placeholder = 'Enter delivery address';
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
        getLocationBtn.innerHTML = '<i class="fas fa-map-marker-alt"></i>';
        getLocationBtn.style.color = '#9ca5b0';
    }

    // Enhanced manual input handling
    deliveryAddress.addEventListener('click', function() {
        if (this.hasAttribute('readonly')) {
            this.removeAttribute('readonly');
            this.placeholder = 'Type your address...';
            this.focus();
        }
    });

    deliveryAddress.addEventListener('blur', function() {
        if (!this.value.trim()) {
            this.setAttribute('readonly', true);
            this.placeholder = 'Enter delivery address';
        }
    });

    // Handle form submission
    const form = getLocationBtn.closest('form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (deliveryAddress.value.trim()) {
            // Proceed with the address
            console.log('Searching for:', deliveryAddress.value);
            // Add your form submission logic here
        }
    });
});
</script>
