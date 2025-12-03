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
        min-width: 450px;
        max-width: 350px;
        transform: translateX(-50%);
        z-index: 1051;
        background: #fff !important;
        border-radius: 16px;
        border: 2px solid #20B2AA;
        box-shadow: 0 20px 40px rgba(32, 178, 170, 0.15), 0 8px 20px rgba(44, 62, 80, 0.1);
        padding: 16px 0;
        animation: fadeIn .18s ease-out;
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
        color: #2C3E50;
        background: transparent !important;
        padding: 14px 14px;
        margin: 4px 8px;
        border-radius: 12px;
        font-size: 1.05rem;
        transition: all 0.2s ease;
        font-weight: 500;
        line-height: 1.4;
    }

    .menu-no-underline {
        text-decoration: none !important;
    }

    .dropdown-item-material small,
    .dropdown-item-material .text-muted {
        color: #7F8C8D !important;
        margin-top: 4px;
        display: block;
        font-size: 0.875rem;
    }

    .dropdown-item-material i {
        min-width: 24px;
        color: #20B2AA;
        transition: color 0.2s ease;
    }

    .dropdown-item-material:focus,
    .dropdown-item-material:hover {
        background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%) !important;
        color: #fff !important;
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(32, 178, 170, 0.3);
    }

    .dropdown-item-material:focus i,
    .dropdown-item-material:hover i,
    .dropdown-item-material:focus small,
    .dropdown-item-material:hover small {
        color: #fff !important;
    }

    .material-dropdown-menu:before {
        content: '';
        display: block;
        position: absolute;
        left: 50%;
        top: -9px;
        transform: translateX(-50%);
        width: 18px;
        height: 18px;
        background: #fff;
        border: 2px solid #20B2AA;
        border-bottom: none;
        border-right: none;
        border-radius: 4px 0 0 0;
        box-shadow: -2px -2px 8px 0 rgba(32, 178, 170, 0.1);
        z-index: 0;
        rotate: 45deg;
    }

    .nav-anim {
        transition: all 0.2s ease;
        border-radius: 12px;
        padding: 8px 16px !important;
    }

    .material-dropdown-parent:hover>.nav-link,
    .material-dropdown-parent:focus-within>.nav-link {
        background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%) !important;
        color: #fff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(32, 178, 170, 0.2);
    }

    .material-dropdown-parent:hover>.nav-link i,
    .material-dropdown-parent:focus-within>.nav-link i {
        color: #fff !important;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(12px) scale(0.98);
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

    /* Enhanced Cart design */
    #desCartLink {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    #desCartLink:hover {
        background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%) !important;
        color: white !important;
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 25px rgba(32, 178, 170, 0.4);
    }

    #desCartLink:hover .fa-shopping-cart {
        color: white !important;
        transform: scale(1.1);
    }

    #desCartLink:hover .badge {
        background: rgba(255, 255, 255, 0.9) !important;
        color: #20B2AA !important;
        transform: scale(1.1);
    }

    /* Enhanced Account Dropdown */
    .account-dropdown>a {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .account-dropdown>a:hover {
        background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%) !important;
        color: white !important;
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 25px rgba(32, 178, 170, 0.4);
    }

    .account-dropdown>a:hover .fa-user {
        color: white !important;
        transform: scale(1.1);
    }

    /* Enhanced Dropdown Menu */
    .account-dropdown .dropdown-menu {
        border: 2px solid #20B2AA !important;
        box-shadow: 0 20px 40px rgba(32, 178, 170, 0.15) !important;
        animation: fadeIn 0.2s ease-out !important;
    }

    .account-dropdown .dropdown-item {
        transition: all 0.2s ease !important;
        border-radius: 8px !important;
        /* margin: 2px 4px !important; */
    }

    .account-dropdown .dropdown-item:hover {
        background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%) !important;
        color: white !important;
        transform: translateX(4px);
    }

    .account-dropdown .dropdown-item:hover i {
        color: white !important;
        transform: scale(1.1);
    }

    /* Enhanced Search Bar */
    .search-container {
        position: relative;
    }

    .search-container input:focus {
        border-color: #20B2AA !important;
        box-shadow: 0 0 0 2px rgba(32, 178, 170, 0.2) !important;
    }

    /* Enhanced Location Display */
    .location-display {
        background: linear-gradient(135deg, #E0FFFF 0%, #F8FFFF 100%);
        border: 1px solid #20B2AA;
        border-radius: 12px;
        padding: 8px 16px;
    }

    /* Smooth transitions for all interactive elements */
    .btn,
    .nav-link,
    .dropdown-item,
    .badge {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    /* Enhanced navbar shadow */
    .navbar {
        box-shadow: 0 2px 20px rgba(32, 178, 170, 0.1) !important;
    }

    /* Mobile Menu Styles */
    .mobile-menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1060;
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .mobile-menu-overlay.show {
        display: block;
        opacity: 1;
    }

    .mobile-menu-sidebar {
        position: fixed;
        top: 0;
        left: -300px;
        width: 300px;
        height: 100%;
        background: #fff;
        z-index: 1061;
        transition: left 0.3s ease;
        overflow-y: auto;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
    }

    .mobile-menu-sidebar.show {
        left: 0;
    }

    .mobile-nav-link {
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #2C3E50;
        text-decoration: none;
        border-bottom: 1px solid #f0f0f0;
        font-weight: 600;
        font-size: 1.05rem;
    }

    .mobile-nav-link:hover {
        background: #f8f9fa;
        color: #20B2AA;
    }

    .mobile-submenu {
        background: #f8f9fa;
        display: none;
    }

    .mobile-submenu.show {
        display: block;
    }

    .mobile-submenu .dropdown-item-material {
        margin: 0;
        border-radius: 0;
        border-bottom: 1px solid #eee;
        padding-left: 30px;
    }
    @media (min-width: 992px) and (max-width: 1250px) {
        /* Show Hamburger Button */
        .navbar button.d-lg-none {
            display: block !important;
        }

        /* Hide Desktop Search and Menus */
        .navbar .d-lg-block,
        .navbar .d-lg-flex {
            display: none !important;
        }
    }
</style>

<nav id="navbar-main" class="navbar navbar-expand-lg sticky-top bg-white px-0" style="z-index:1041;min-height:62px;">
    <div class="container-fluid align-items-center" style="padding-left:1.5rem;padding-right:1.5rem;min-height:59px;">
        <!-- Logo -->
        <div class="d-flex flex-column align-items-start me-4" style="min-width:170px;">
            <a href="/" class="text-decoration-none">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('logo/eatzhub.png') }}" alt="EatzHub Logo" class="me-2" style="height: 42px; width: auto; transition: transform 0.3s ease;">
                </div>
            </a>
        </div>

        <!-- Hamburger Button -->
        <button class="btn d-lg-none ms-auto" type="button" onclick="toggleMobileMenu()" style="color: #20B2AA; font-size: 1.5rem; border: none; background: transparent;">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Enhanced Location Display -->
        @if( request()->get('location') )
        <!-- <div class="me-3 location-display" style="z-index: 10">
            <span class="text-muted small fw-semibold">{{ __('DELIVERING TO')}} :</span>
            <b class="text-dark ms-1">{{ request()->get('location') }}</b>
            <a data-toggle="modal" href="#locationset" class="text-primary ms-2 fw-bold">
                <small>({{ __('change')}})</small>
            </a>
        </div> -->
        @endif

        <!-- Enhanced Search -->
        <form class="mx-2 flex-grow-1 search-container d-none d-lg-block" style="max-width:315px;">
            <div class="position-relative w-100">
                <input type="text"
                    class="form-control ps-5 pe-4 py-2 rounded-pill"
                    style="background:#f8f9fa;border:2px solid #E0FFFF;font-size:15px;transition: all 0.3s ease;"
                    placeholder="Enter delivery address"
                    id="deliveryAddress"
                    readonly>
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 pt-1"
                    style="color:#20B2AA; cursor: pointer; transition: color 0.3s ease;"
                    id="getLocationBtn">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <button class="btn position-absolute top-50 end-0 translate-middle-y rounded-circle d-flex align-items-center justify-content-center me-1"
                    type="submit"
                    style="width:2.1rem;height:2.1rem;background:linear-gradient(135deg, #20B2AA 0%, #008B8B 100%);color:#fff;border:none;transition: all 0.3s ease;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <!-- Enhanced Main Menus -->
        <ul class="nav ms-2 me-auto align-items-center d-none d-lg-flex" style="gap:16px;min-height:59px;">
            <!-- Discover Menu -->
            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">
                    <i class="fas fa-compass me-1" style="color: #20B2AA;"></i>
                    Discover <i class="fas fa-chevron-down ms-1" style="font-size: 0.8em;"></i>
                </a>
                <div class="material-dropdown-menu discover-dropdown">
                    <!-- Dropdown content remains the same -->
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

            <!-- Cuisine Menu -->
            <!-- <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">
                    <i class="fas fa-utensils me-1" style="color: #20B2AA;"></i>
                    Cuisine <i class="fas fa-chevron-down ms-1" style="font-size: 0.8em;"></i>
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
            </li> -->

            <!-- Cities Menu -->
            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">
                    <i class="fas fa-map-marker-alt me-1" style="color: #20B2AA;"></i>
                    Cities <i class="fas fa-chevron-down ms-1" style="font-size: 0.8em;"></i>
                </a>
                <div class="material-dropdown-menu py-2">
                    <!-- Dropdown content remains the same -->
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

            <!-- Restaurants Menu -->
            <li class="nav-item dropdown material-dropdown-parent restaurants-dropdown">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">
                    <i class="fas fa-store me-1" style="color: #20B2AA;"></i>
                    Restaurants <i class="fas fa-chevron-down ms-1" style="font-size: 0.8em;"></i>
                </a>
                <div class="material-dropdown-menu py-2">
                    <!-- Dropdown content remains the same -->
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

        <!-- Enhanced Right Side Navigation -->
        <div class="d-flex align-items-center ms-1 d-none d-lg-flex" style="gap:12px;">
            <!-- Enhanced Cart Button -->
            <li class="web-menu list-unstyled" id="cartButtonHolder">
                @if(!config('settings.is_pos_cloud_mode'))
                <a id="desCartLink" onclick="openNav()" class="btn btn-icon rounded-pill px-4 py-2 border-0 fw-semibold d-flex align-items-center"
                    style="cursor:pointer; background: linear-gradient(135deg, #E0FFFF 0%, #F0FFFF 100%); color: #2C3E50; border: 1px solid #20B2AA;">
                    <span class="btn-inner--icon me-2">
                        <i class="fa fa-shopping-cart" style="color: #20B2AA;"></i>
                    </span>
                    <span class="nav-link-inner--text">{{ __('Cart') }}</span>
                    <span v-if="counter>0" class="badge rounded-pill px-2 py-1 ms-2 fw-bold"
                        style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); color: white;">
                        @{{ counter }}
                    </span>
                </a>
                @endif
            </li>

            <!-- Enhanced Account Button with Dropdown -->
            <div class="dropdown account-dropdown d-none d-lg-block">
                <a href="#" class="btn btn-icon rounded-pill px-4 py-2 border-0 fw-semibold dropdown-toggle d-flex align-items-center"
                    style="cursor:pointer; background: linear-gradient(135deg, #E0FFFF 0%, #F0FFFF 100%); color: #2C3E50; border: 1px solid #20B2AA; min-width: 100px;"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="btn-inner--icon me-2">
                        <i class="fas fa-user" style="color: #20B2AA;"></i>
                    </span>
                    <span class="nav-link-inner--text">Account</span>
                </a>

                <!-- Enhanced Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2"
                    style="min-width: 200px; background: linear-gradient(135deg, #E0FFFF 0%, #F8FFFF 100%);">
                    <li>
                        <a class="dropdown-item rounded-2 px-3 py-3 fw-medium d-flex align-items-center"
                            href="/profile"
                            style="color: #2C3E50;">
                            <i class="fas fa-user-circle me-3" style="color: #20B2AA; width: 20px;"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded-2 px-3 py-3 fw-medium d-flex align-items-center"
                            href="/login?showCreate=true"
                            style="color: #2C3E50;">
                            <i class="fas fa-sign-in-alt me-3" style="color: #20B2AA; width: 20px;"></i>
                            <span>Login</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded-2 px-3 py-3 fw-medium d-flex align-items-center"
                            href="{{ route('newrestaurant.register') }}"
                            style="color: #2C3E50;">
                            <i class="fas fa-user-plus me-3" style="color: #20B2AA; width: 20px;"></i>
                            <span>Registration</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay" onclick="toggleMobileMenu()"></div>

<!-- Mobile Menu Sidebar -->
<div class="mobile-menu-sidebar" id="mobileMenuSidebar">
    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <img src="{{ asset('logo/eatzhub.png') }}" alt="EatzHub Logo" style="height: 35px; width: auto;">
        <button class="btn btn-sm" onclick="toggleMobileMenu()" style="color: #7F8C8D; font-size: 1.2rem;">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Mobile Search -->
    <div class="p-3 border-bottom bg-light">
        <form class="search-container w-100">
            <div class="position-relative w-100">
                <input type="text"
                    class="form-control ps-5 pe-4 py-2 rounded-pill"
                    style="background:#fff;border:2px solid #E0FFFF;font-size:15px;"
                    placeholder="Enter delivery address"
                    id="deliveryAddressMobile"
                    readonly>
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 pt-1"
                    style="color:#20B2AA; cursor: pointer;"
                    id="getLocationBtnMobile">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <button class="btn position-absolute top-50 end-0 translate-middle-y rounded-circle d-flex align-items-center justify-content-center me-1"
                    type="submit"
                    style="width:2.1rem;height:2.1rem;background:linear-gradient(135deg, #20B2AA 0%, #008B8B 100%);color:#fff;border:none;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Mobile Links -->
    <div class="flex-grow-1 overflow-auto">
        <!-- Discover -->
        <div>
            <a href="#" class="mobile-nav-link" onclick="toggleMobileSubmenu('discoverSubmenu')">
                <span><i class="fas fa-compass me-2" style="color: #20B2AA;"></i> Discover</span>
                <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i>
            </a>
            <div id="discoverSubmenu" class="mobile-submenu">
                <a class="dropdown-item-material d-flex align-items-start menu-no-underline" href="{{ route('explore.filter', 'top-near-you') }}">
                    <i class="far fa-star fs-5 me-3 mt-1"></i>
                    <div><span class="fw-semibold">Top Near You</span></div>
                </a>
                <a class="dropdown-item-material d-flex align-items-start menu-no-underline" href="{{ route('explore.filter', 'under-30-minutes') }}">
                    <i class="far fa-clock fs-5 me-3 mt-1"></i>
                    <div><span class="fw-semibold">Under 30 Minutes</span></div>
                </a>
                <a class="dropdown-item-material d-flex align-items-start menu-no-underline" href="{{ route('explore.filter', 'new-on-eatzhub') }}">
                    <i class="fas fa-utensils fs-5 me-3 mt-1"></i>
                    <div><span class="fw-semibold">New on EatzHub</span></div>
                </a>
                <a class="dropdown-item-material d-flex align-items-start menu-no-underline" href="{{ route('explore.filter', 'deals') }}">
                    <i class="fas fa-tags fs-5 me-3 mt-1"></i>
                    <div><span class="fw-semibold">Deals</span></div>
                </a>
                <a class="dropdown-item-material d-flex align-items-start menu-no-underline" href="{{ route('explore.filter', 'group-orders') }}">
                    <i class="far fa-users fs-5 me-3 mt-1"></i>
                    <div><span class="fw-semibold">Group Orders</span></div>
                </a>
            </div>
        </div>

        <!-- Cities -->
        <div>
            <a href="#" class="mobile-nav-link" onclick="toggleMobileSubmenu('citiesSubmenu')">
                <span><i class="fas fa-map-marker-alt me-2" style="color: #20B2AA;"></i> Cities</span>
                <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i>
            </a>
            <div id="citiesSubmenu" class="mobile-submenu">
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'san-francisco') }}">San Francisco, CA</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'los-angeles') }}">Los Angeles, CA</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'seattle') }}">Seattle, WA</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'denver') }}">Denver, CO</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'miami') }}">Miami, FL</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'new-york') }}">New York, NY</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'chicago') }}">Chicago, IL</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'austin') }}">Austin, TX</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'portland') }}">Portland, OR</a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('explore.city', 'boston') }}">Boston, MA</a>
            </div>
        </div>

        <!-- Restaurants -->
        <div>
            <a href="#" class="mobile-nav-link" onclick="toggleMobileSubmenu('restaurantsSubmenu')">
                <span><i class="fas fa-store me-2" style="color: #20B2AA;"></i> Restaurants</span>
                <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i>
            </a>
            <div id="restaurantsSubmenu" class="mobile-submenu">
                <a class="dropdown-item-material menu-no-underline" href="{{ route('merchent.why-100-percent') }}">
                    <div class="fw-bold">Why Keep 100%</div>
                </a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('merchent.pricing') }}">
                    <div class="fw-bold">Pricing</div>
                </a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('merchent.faq') }}">
                    <div class="fw-bold">FAQ</div>
                </a>
            </div>
        </div>

        <!-- Account & Cart -->
        <div class="border-top mt-2 pt-2">
            @if(!config('settings.is_pos_cloud_mode'))
            <a href="#" onclick="openNav(); toggleMobileMenu();" class="mobile-nav-link">
                <span><i class="fa fa-shopping-cart me-2" style="color: #20B2AA;"></i> Cart</span>
                <span v-if="counter>0" class="badge rounded-pill" style="background: #20B2AA;">@{{ counter }}</span>
            </a>
            @endif

            <a href="#" class="mobile-nav-link" onclick="toggleMobileSubmenu('accountSubmenu')">
                <span><i class="fas fa-user me-2" style="color: #20B2AA;"></i> Account</span>
                <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i>
            </a>
            <div id="accountSubmenu" class="mobile-submenu">
                <a class="dropdown-item-material menu-no-underline" href="/profile">
                    <i class="fas fa-user-circle me-2"></i> Profile
                </a>
                <a class="dropdown-item-material menu-no-underline" href="/login?showCreate=true">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </a>
                <a class="dropdown-item-material menu-no-underline" href="{{ route('newrestaurant.register') }}">
                    <i class="fas fa-user-plus me-2"></i> Registration
                </a>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript remains exactly the same -->
<script>
    // Your location detection script from new design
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

                        switch (error.code) {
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
                        timeout: 15000,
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
            // 1) Try Google Geocoding first (much better at exact street addresses)
            const googleApiKey = 'YOUR_GOOGLE_MAPS_API_KEY_HERE'; // <-- put your key here

            if (googleApiKey && googleApiKey !== 'YOUR_GOOGLE_MAPS_API_KEY_HERE') {
                const googleUrl =
                    `https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=${googleApiKey}`;

                fetch(googleUrl)
                    .then(response => {
                        if (!response.ok) throw new Error('Google Geocode network error');
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'OK' && data.results && data.results.length) {
                            const formattedAddress = formatGoogleAddress(data.results[0]);

                            if (formattedAddress) {
                                deliveryAddress.value = formattedAddress;
                                deliveryAddress.placeholder = 'Enter delivery address';

                                getLocationBtn.innerHTML = '<i class="fas fa-check"></i>';
                                getLocationBtn.style.color = '#28a745';
                                setTimeout(resetLocationUI, 2000);
                                return; // ✅ done
                            }
                        }
                        // If Google didn’t give a usable address, fall back to Nominatim
                        getAddressFromNominatim(lat, lng);
                    })
                    .catch(() => {
                        // On any Google error, fall back to Nominatim
                        getAddressFromNominatim(lat, lng);
                    });
            } else {
                // No API key configured – go straight to Nominatim
                getAddressFromNominatim(lat, lng);
            }
        }

        function getAddressFromNominatim(lat, lng) {
            const url =
                `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;

            fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Nominatim network error');
                    return response.json();
                })
                .then(data => {
                    if (data && (data.address || data.display_name)) {
                        const formattedAddress = formatNominatimAddress(data);

                        deliveryAddress.value = formattedAddress;
                        deliveryAddress.placeholder = 'Enter delivery address';

                        getLocationBtn.innerHTML = '<i class="fas fa-check"></i>';
                        getLocationBtn.style.color = '#28a745';
                        setTimeout(resetLocationUI, 2000);
                    } else {
                        throw new Error('No address found');
                    }
                })
                .catch(() => {
                    // Final fallback – show precise coordinates if no address available
                    deliveryAddress.value = `Near ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    deliveryAddress.placeholder = 'Unable to get full address';
                    setTimeout(() => {
                        resetLocationUI();
                        deliveryAddress.placeholder = 'Enter delivery address';
                    }, 3000);
                });
        }

        // Google result → exact street address
        function formatGoogleAddress(result) {
            const components = result.address_components || [];

            const streetNumber = getGoogleComponent(components, 'street_number');
            const route = getGoogleComponent(components, 'route');
            const locality = getGoogleComponent(components, 'locality') ||
                getGoogleComponent(components, 'sublocality') ||
                getGoogleComponent(components, 'administrative_area_level_3');
            const state = getGoogleComponent(components, 'administrative_area_level_1');
            const postcode = getGoogleComponent(components, 'postal_code');

            const line1Parts = [];
            if (streetNumber) line1Parts.push(streetNumber);
            if (route) line1Parts.push(route);

            const line1 = line1Parts.join(' ').trim();

            const parts = [];
            if (line1) parts.push(line1);
            if (locality) parts.push(locality);
            if (state) parts.push(state);
            if (postcode) parts.push(postcode);

            if (parts.length === 0 && result.formatted_address) {
                return result.formatted_address;
            }

            return parts.join(', ');
        }

        function getGoogleComponent(components, type) {
            const comp = components.find(c => c.types && c.types.includes(type));
            return comp ? comp.long_name : '';
        }

        // Nominatim result → best-effort street address
        function formatNominatimAddress(data) {
            const addr = data.address || {};
            const line1Parts = [];

            if (addr.house_number) {
                line1Parts.push(addr.house_number);
            } else if (addr.building) {
                line1Parts.push(addr.building);
            }

            if (addr.road) {
                line1Parts.push(addr.road);
            } else if (addr.pedestrian) {
                line1Parts.push(addr.pedestrian);
            } else if (addr.residential) {
                line1Parts.push(addr.residential);
            }

            const line1 = line1Parts.join(' ').trim();

            const locality =
                addr.city ||
                addr.town ||
                addr.village ||
                addr.suburb ||
                addr.neighbourhood ||
                addr.hamlet ||
                addr.city_district ||
                '';

            const state = addr.state || addr.region || '';
            const postcode = addr.postcode || '';

            const parts = [];
            if (line1) parts.push(line1);
            if (locality) parts.push(locality);
            if (state) parts.push(state);
            if (postcode) parts.push(postcode);

            if (parts.length === 0 && data.display_name) {
                return data.display_name;
            }

            return parts.join(', ');
        }

        function formatAddress(data) {
            const addr = data.address || data || {};

            const line1Parts = [];

            if (addr.house_number) {
                line1Parts.push(addr.house_number);
            } else if (addr.building) {
                line1Parts.push(addr.building);
            }

            if (addr.road) {
                line1Parts.push(addr.road);
            } else if (addr.pedestrian) {
                line1Parts.push(addr.pedestrian);
            } else if (addr.residential) {
                line1Parts.push(addr.residential);
            }

            const line1 = line1Parts.join(' ').trim();

            const locality =
                addr.city ||
                addr.town ||
                addr.village ||
                addr.suburb ||
                addr.neighbourhood ||
                addr.hamlet ||
                addr.city_district ||
                '';

            const state = addr.state || addr.region || '';
            const postcode = addr.postcode || '';

            const parts = [];
            if (line1) parts.push(line1);
            if (locality) parts.push(locality);
            if (state) parts.push(state);
            if (postcode) parts.push(postcode);

            if (parts.length === 0 && data.display_name) {
                return data.display_name;
            }

            return parts.join(', ');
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
                console.log('Searching for:', deliveryAddress.value);
            }
        });

        // --- Mobile Search Logic ---
        const getLocationBtnMobile = document.getElementById('getLocationBtnMobile');
        const deliveryAddressMobile = document.getElementById('deliveryAddressMobile');

        if (getLocationBtnMobile && deliveryAddressMobile) {
            getLocationBtnMobile.addEventListener('click', function() {
                getLocationBtnMobile.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                getLocationBtnMobile.style.color = '#20b2aa';
                deliveryAddressMobile.placeholder = 'Detecting your location...';
                deliveryAddressMobile.value = '';

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            deliveryAddressMobile.placeholder = 'Getting address...';
                            getAddressFromCoordinatesMobile(position.coords.latitude, position.coords.longitude);
                        },
                        function(error) {
                            console.error('Error getting location:', error);
                            deliveryAddressMobile.placeholder = 'Unable to detect location';
                            setTimeout(() => {
                                resetLocationUIMobile();
                                deliveryAddressMobile.placeholder = 'Enter delivery address';
                            }, 3000);
                        }, {
                            enableHighAccuracy: true,
                            timeout: 15000,
                            maximumAge: 60000
                        }
                    );
                } else {
                    deliveryAddressMobile.placeholder = 'Browser does not support location';
                }
            });

            deliveryAddressMobile.addEventListener('click', function() {
                if (this.hasAttribute('readonly')) {
                    this.removeAttribute('readonly');
                    this.placeholder = 'Type your address...';
                    this.focus();
                }
            });

            deliveryAddressMobile.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.setAttribute('readonly', true);
                    this.placeholder = 'Enter delivery address';
                }
            });

            const formMobile = getLocationBtnMobile.closest('form');
            formMobile.addEventListener('submit', function(e) {
                e.preventDefault();
                if (deliveryAddressMobile.value.trim()) {
                    console.log('Searching for:', deliveryAddressMobile.value);
                }
            });
        }

        function resetLocationUIMobile() {
            getLocationBtnMobile.innerHTML = '<i class="fas fa-map-marker-alt"></i>';
            getLocationBtnMobile.style.color = '#20B2AA';
        }

        function getAddressFromCoordinatesMobile(lat, lng) {
            const googleApiKey = 'YOUR_GOOGLE_MAPS_API_KEY_HERE';
            if (googleApiKey && googleApiKey !== 'YOUR_GOOGLE_MAPS_API_KEY_HERE') {
                const googleUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=${googleApiKey}`;
                fetch(googleUrl)
                    .then(response => {
                        if (!response.ok) throw new Error('Google Geocode network error');
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'OK' && data.results && data.results.length) {
                            const formattedAddress = formatGoogleAddress(data.results[0]);
                            if (formattedAddress) {
                                deliveryAddressMobile.value = formattedAddress;
                                deliveryAddressMobile.placeholder = 'Enter delivery address';
                                getLocationBtnMobile.innerHTML = '<i class="fas fa-check"></i>';
                                getLocationBtnMobile.style.color = '#28a745';
                                setTimeout(resetLocationUIMobile, 2000);
                                return;
                            }
                        }
                        getAddressFromNominatimMobile(lat, lng);
                    })
                    .catch(() => getAddressFromNominatimMobile(lat, lng));
            } else {
                getAddressFromNominatimMobile(lat, lng);
            }
        }

        function getAddressFromNominatimMobile(lat, lng) {
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
            fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Nominatim network error');
                    return response.json();
                })
                .then(data => {
                    if (data && (data.address || data.display_name)) {
                        // Reuse existing formatNominatimAddress since it is pure
                        const formattedAddress = formatNominatimAddress(data);
                        deliveryAddressMobile.value = formattedAddress;
                        deliveryAddressMobile.placeholder = 'Enter delivery address';
                        getLocationBtnMobile.innerHTML = '<i class="fas fa-check"></i>';
                        getLocationBtnMobile.style.color = '#28a745';
                        setTimeout(resetLocationUIMobile, 2000);
                    } else {
                        throw new Error('No address found');
                    }
                })
                .catch(() => {
                    deliveryAddressMobile.value = `Near ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    deliveryAddressMobile.placeholder = 'Unable to get full address';
                    setTimeout(() => {
                        resetLocationUIMobile();
                        deliveryAddressMobile.placeholder = 'Enter delivery address';
                    }, 3000);
                });
        }
    });

    function toggleMobileMenu() {
        const overlay = document.getElementById('mobileMenuOverlay');
        const sidebar = document.getElementById('mobileMenuSidebar');
        overlay.classList.toggle('show');
        sidebar.classList.toggle('show');
        if (sidebar.classList.contains('show')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }

    function toggleMobileSubmenu(id) {
        const submenu = document.getElementById(id);
        submenu.classList.toggle('show');
        const link = submenu.previousElementSibling;
        const icon = link.querySelector('.fa-chevron-down');
        if (submenu.classList.contains('show')) {
            icon.style.transform = 'rotate(180deg)';
        } else {
            icon.style.transform = 'rotate(0deg)';
        }
    }
</script>
