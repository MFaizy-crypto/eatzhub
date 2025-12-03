<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EatzHub - The Future of Food Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Header Styles */
        .navbar {
            background: var(--white) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 2rem;
            color: var(--primary-teal) !important;
        }

        .navbar-tagline {
            font-size: 0.8rem;
            color: var(--light-gray);
            margin-top: -5px;
        }

        .search-container {
            position: relative;
            max-width: 400px;
        }

        .search-input {
            border: 2px solid #E0E0E0;
            border-radius: 25px;
            padding: 12px 20px 12px 45px;
            width: 100%;
            font-size: 14px;
        }

        .search-input:focus {
            border-color: var(--primary-teal);
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(32, 178, 170, 0.25);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--light-gray);
        }

        .search-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-teal);
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            color: white;
        }

        .nav-link {
            color: var(--dark-gray) !important;
            font-weight: 500;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: var(--primary-teal) !important;
        }

        /* Hero Section */
        .hero-section {
                background:
                    linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                    url('{{ asset('images/hero-bg.png') }}');
                background-size: cover;
                background-position: center;
                min-height: 100vh;
                display: flex;
                align-items: flex-start;
                position: relative;
                padding-top: 6rem;
            }

        .hero-content {
            color: white;
            text-align: center;
            width: 100%;
        }

        .hero-title {
            font-size: 5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            margin-top: 6rem;
            line-height: 1.1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-teal {
            color: var(--primary-teal);
            text-shadow:
                0 0 10px rgba(32, 178, 170, 0.8),
                0 0 20px rgba(32, 178, 170, 0.6),
                0 0 30px rgba(32, 178, 170, 0.4);
            font-size: 5.2rem;
            display: block;
            margin-top: 0.2rem;
        }

        .hero-welcome {
            display: block;
            font-size: 5rem;
        }

        .hero-search {
            max-width: 500px;
            margin: 0 auto 3rem;
        }

        .hero-search-input {
            border: none;
            border-radius: 25px;
            padding: 15px 25px 15px 50px;
            width: 100%;
            font-size: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .hero-search-input:focus {
            outline: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .hero-search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--light-gray);
            font-size: 18px;
        }

        .hero-search-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-teal);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            font-size: 16px;
        }

        .feature-cards {
            margin-top: 6rem;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
            height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            border: 1px solid rgba(32, 178, 170, 0.2);
        }

        .growth-card {
            background: white;
            border: 1px solid rgba(32, 178, 170, 0.2);
            border-radius: 15px;
            padding: 2.5rem 2rem;
            text-align: left;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
            height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 4rem;
            color: var(--primary-teal);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .growth-icon {
            width: 80px;
            height: 80px;
            background: rgba(32, 178, 170, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .growth-icon i {
            font-size: 2.5rem;
            color: var(--primary-teal);
        }

        .feature-title {
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 1rem;
            font-size: 1.3rem;
            text-align: center;
        }

        .feature-description {
            color: var(--dark-gray);
            font-size: 1rem;
            line-height: 1.4;
            text-align: center;
        }

        /* Growth Partner Section */
        .growth-section {
            padding: 5rem 0;
            background: white;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            color: var(--dark-gray);
            text-align: center;
            margin-bottom: 1rem;
        }

        .section-teal {
            color: var(--primary-teal);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--light-gray);
            text-align: center;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Why Restaurants Section */
        .why-section {
            padding: 5rem 0;
            background: white;
        }

        .why-container {
            background: white;
            border: 1px solid rgba(32, 178, 170, 0.2);
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .why-list {
            list-style: none;
            padding: 0;
        }

        .why-list li {
            padding: 1rem 0;
            font-size: 1.1rem;
            color: var(--dark-gray);
        }

        .why-list i {
            color: var(--primary-teal);
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        .cta-box {
            background: var(--primary-teal);
            border-radius: 15px;
            padding: 3rem;
            color: white;
            text-align: center;
        }

        .cta-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-btn {
            background: var(--dark-teal);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .cta-btn:hover {
            background: #006666;
            transform: translateY(-2px);
        }

        .cta-small-text {
            font-size: 0.8rem;
            opacity: 0.8;
            margin-top: 1rem;
        }

        /* Top Rated Section */
        .top-rated-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            padding: 5rem 0;
            color: white;
            position: relative;
        }

        .restaurant-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 2rem;
            transition: all 0.4s ease;
            position: relative;
            height: 350px;
        }

        .restaurant-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .restaurant-image {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .restaurant-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(32, 178, 170, 0.1), rgba(0, 139, 139, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .restaurant-card:hover .restaurant-image::before {
            opacity: 1;
        }

        .restaurant-rating {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark-gray);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .restaurant-rating i {
            color: #FFD700;
        }

        .restaurant-info {
            padding: 1.8rem;
            color: var(--dark-gray);
            position: relative;
        }

        .restaurant-name {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
            color: var(--dark-gray);
        }

        .restaurant-cuisine {
            color: var(--primary-teal);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .restaurant-desc {
            color: var(--light-gray);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        .restaurant-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .restaurant-price {
            font-weight: 600;
            color: var(--primary-teal);
            font-size: 1.1rem;
        }

        .restaurant-delivery {
            font-size: 0.9rem;
            color: var(--light-gray);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .restaurant-delivery i {
            color: var(--primary-teal);
        }

        .view-all-btn {
            background: white;
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: var(--dark-gray);
            font-weight: 600;
            font-size: 1rem;
            float: right;
            margin-top: -60px;
            margin-right: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .view-all-btn:hover {
            background: var(--primary-teal);
            color: white;
            transform: translateY(-2px);
        }

        /* Support Section */
        .support-section {
            background: linear-gradient(135deg, var(--primary-teal) 0%, var(--dark-teal) 100%);
            padding: 5rem 0;
            text-align: center;
            color: white;
            border-radius: 15px;
            margin: 3rem 0;
            box-shadow: 0 10px 30px rgba(32, 178, 170, 0.3);
        }

        .support-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .support-main-text {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .support-subtitle {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 2.5rem;
        }

        .support-btn {
            background: white;
            border: none;
            border-radius: 25px;
            padding: 15px 35px;
            color: var(--primary-teal);
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0 auto 1.5rem;
            display: block;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .support-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        .support-small-text {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: white;
            padding: 3rem 0 1rem;
        }

        .footer-logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-teal);
            margin-bottom: 0.5rem;
        }

        .footer-tagline {
            color: var(--light-gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .footer-description {
            color: var(--light-gray);
            font-size: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
        }

        .social-icon {
            color: var(--light-gray);
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: var(--primary-teal);
        }

        .footer-column h6 {
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 1rem;
        }

        .footer-column ul {
            list-style: none;
            padding: 0;
        }

        .footer-column ul li {
            margin-bottom: 0.5rem;
        }

        .footer-column ul li a {
            color: var(--light-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: var(--primary-teal);
        }

        .footer-bottom {
            border-top: 1px solid #E0E0E0;
            padding-top: 1rem;
            margin-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: var(--light-gray);
        }

        .footer-bottom a {
            color: var(--light-gray);
            text-decoration: none;
            margin-left: 1rem;
        }

        .footer-bottom a:hover {
            color: var(--primary-teal);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section {
                padding-top: 6rem;
                min-height: 80vh;
            }

            .hero-title {
                font-size: 3rem;
                margin-bottom: 2rem;
            }

            .hero-welcome {
                font-size: 3rem;
            }

            .hero-teal {
                font-size: 3.2rem;
            }

            .feature-card {
                height: 250px;
                padding: 2rem 1.5rem;
            }

            .feature-icon {
                font-size: 3.5rem;
                margin-bottom: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .navbar-nav {
                text-align: center;
                margin-top: 1rem;
            }

            .search-container {
                margin: 1rem auto;
            }

            .support-btn {
                display: block;
                margin: 10px auto;
                width: 200px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .footer-bottom a {
                margin: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .hero-section {
                padding-top: 5rem;
            }

            .hero-title {
                font-size: 2.5rem;
                margin-bottom: 1.5rem;
            }

            .hero-welcome {
                font-size: 2.5rem;
            }

            .hero-teal {
                font-size: 2.7rem;
            }
        }
        .material-dropdown-parent {position:relative; min-height:43px;}
      .material-dropdown-menu {
        display: none;
        position: absolute;
        left: 50%;
        top: 42px;
        min-width:400px; max-width:350px;
        transform: translateX(-50%);
        z-index: 1051;
        background: #fff !important;
        border-radius: 11px;
        border: 1.5px solid #e2e6ea;
        box-shadow: 0 11px 36px rgba(19,22,24,0.11), 0 2px 9px rgba(44,62,80,0.07);
        padding: 12px 0 12px 0;
        animation: fadeIn .18s linear;
      }
      .material-dropdown-parent:hover .material-dropdown-menu,
      .material-dropdown-parent:focus-within .material-dropdown-menu {
        display: block;
      }
      .nav-link, .dropdown-item-material, .dropdown-item-material * { text-decoration: none !important; }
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
      .menu-no-underline {text-decoration: none !important;}
      .dropdown-item-material small, .dropdown-item-material .text-muted {color: #6c757d !important; margin-top:2px;display:block;}
      .dropdown-item-material i {min-width:22px; color:#20b2aa;}
      .dropdown-item-material:focus,
      .dropdown-item-material:hover {
        background: #20b2aa !important;
        color: #f6fafd !important;
        text-decoration:none !important;
      }
      .dropdown-item-material:focus i,
      .dropdown-item-material:hover i {color:#f6fafd;}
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
        box-shadow: 0 2px 11px 0 rgba(19,22,24,0.07);
        z-index: 0;
        rotate: 45deg;
      }
      .nav-anim {
        transition: background 0.13s, color 0.13s;
        border-radius: 8px;
        padding-left: 7px !important;
        padding-right: 7px !important;
      }
      .material-dropdown-parent:hover > .nav-link,.material-dropdown-parent:focus-within > .nav-link {
        background: #20b2aa !important;
        color: #fff !important;
      }
      .material-dropdown-parent:hover > .nav-link i,.material-dropdown-parent:focus-within > .nav-link i {
        color: #fff !important;
      }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(7px) scale(1.04); }
        to { opacity: 1; transform: translateY(0) scale(1); }
      }
      @media (max-width:950px) {.navbar .mx-2.flex-grow-1{max-width:130px;}}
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
</head>
<body>
    <!-- Modern White Material Navbar START -->

<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm px-0" style="z-index:1041;min-height:62px;">
    <div class="container-fluid align-items-center" style="padding-left:1.5rem;padding-right:1.5rem;min-height:59px;">
        <!-- Logo+Tagline -->
        <div class="d-flex flex-column align-items-start me-4" style="min-width:170px;">
            <div class="d-flex align-items-center">
                <div class="me-2 rounded-circle bg-white" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;border:3px solid #20b2aa;font-size:1.6rem;color:#20b2aa;font-weight:bold;">e</div>
                <span class="navbar-brand m-0 p-0 fw-bold fs-4 lh-sm" style="color:#222;">EatzHub</span>
            </div>
            <div style="font-size:0.91rem;color:#21b2aa;font-weight:500;line-height:1.0;margin-left:2px;margin-top:0;">The Future of Food Delivery</div>
        </div>
        <!-- Search -->
        <form class="mx-2 flex-grow-1" style="max-width:315px;">
            <div class="position-relative w-100">
                <input type="text" class="form-control ps-5 pe-4 py-2 rounded-pill" style="background:#fcfcfc;border:1.7px solid #d6dadf;font-size:15px;" placeholder="Enter delivery address">
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 pt-1" style="color:#9ca5b0;"><i class="fas fa-map-marker-alt"></i></span>
                <button class="btn position-absolute top-50 end-0 translate-middle-y rounded-circle d-flex align-items-center justify-content-center me-1" type="submit" style="width:2.05rem;height:2.05rem;background:#20b2aa;color:#fff;border:none;"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <!-- Main Menus -->
        <ul class="nav ms-2 me-auto align-items-center" style="gap:21px;min-height:59px;">
            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">Discover <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i></a>
                <div class="material-dropdown-menu discover-dropdown">
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="#">
                        <i class="far fa-star fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Top Near You</span><br>
                            <small class="text-muted">Highest rated restaurants in your area</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="#">
                        <i class="far fa-clock fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Under 30 Minutes</span><br>
                            <small class="text-muted">Quick delivery options</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="#">
                        <i class="fas fa-utensils fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">New on EatzHub</span><br>
                            <small class="text-muted">Recently joined restaurants</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="#">
                        <i class="fas fa-tags fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Deals</span><br>
                            <small class="text-muted">Special offers and promotions</small>
                        </div>
                    </a>
                    <a class="dropdown-item-material d-flex align-items-start rounded-2 menu-no-underline" href="#">
                        <i class="far fa-users fs-5 me-3 mt-1"></i>
                        <div>
                            <span class="fw-semibold">Group Orders</span><br>
                            <small class="text-muted">Perfect for teams and families</small>
                        </div>
                    </a>
                </div>
            </li>
            <li class="nav-item dropdown material-dropdown-parent">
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
            </li>
            <li class="nav-item dropdown material-dropdown-parent">
                <a class="nav-link fw-semibold text-dark px-0 nav-anim" href="#">Cities <i class="fas fa-chevron-down ms-1" style="font-size: 0.85em;"></i></a>
                <div class="material-dropdown-menu py-2">
                    <div class="container-fluid" style="min-width:330px;max-width:700px;">
                        <div class="row g-0">
                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline" href="#">San Francisco, CA</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Los Angeles, CA</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Seattle, WA</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Denver, CO</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Miami, FL</a>
                            </div>
                            <div class="col-6">
                                <a class="dropdown-item-material menu-no-underline" href="#">New York, NY</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Chicago, IL</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Austin, TX</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Portland, OR</a>
                                <a class="dropdown-item-material menu-no-underline" href="#">Boston, MA</a>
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
                    <a class="dropdown-item-material menu-no-underline d-block" href="#">
                        <div class="fw-bold">Pricing</div>
                        <small class="text-muted">Transparent pricing with no hidden fees</small>
                    </a>
                    <a class="dropdown-item-material menu-no-underline d-block" href="#">
                        <div class="fw-bold">Onboard Now</div>
                        <small class="text-muted">Start your journey with EatzHub</small>
                    </a>
                    <a class="dropdown-item-material menu-no-underline d-block" href="#">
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


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="hero-welcome">Welcome To</span>
                     <span class="hero-teal">EatzHub</span>
                </h1>
                 @if(config('settings.enable_location_search'))
                <form action="{{ route('front') }}">
                    <div class="hero-search position-relative">
                        <!-- Input -->
                        <input
                            type="text"
                            class="hero-search-input form-control{{ $errors->has('location') ? ' is-invalid' : '' }}"
                            name="location"
                            id="txtlocation"
                            value="{{ $lastaddress }}"
                            placeholder="{{ __('Enter your street or address') }}"
                            required
                        >

                        <!-- Icon inside input -->
                        <i class="fas fa-map-marker-alt hero-search-icon"></i>

                        <!-- Button to detect current location -->
                        <button
                            type="button"
                            class="hero-search-btn"
                            id="search_location"
                            data-toggle="tooltip"
                            data-placement="top"
                            title="{{ __('Get my current location') }}"
                        >
                            <i class="fas fa-crosshairs"></i>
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
                        <button type="submit" class="cta-btn" id="delivery">
                            {{ __('Delivery') }}
                        </button>
                        <span>{{ __('or') }}</span>&nbsp;&nbsp;
                        <button type="submit" class="cta-btn" id="pickup">
                            {{ __('Pickup') }}
                        </button>
                    </div>
                </form>

                @endif
                <div class="row feature-cards">
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt" style="font-style: normal; -webkit-text-stroke: 2px var(--primary-teal); color: transparent;"></i>
                            </div>
                            <h4 class="feature-title">100% to Restaurants</h4>
                            <p class="feature-description">Restaurants keep every penny of your order value.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="far fa-clock"></i>
                            </div>
                            <h4 class="feature-title">Fast Delivery</h4>
                            <p class="feature-description">Quick delivery from your favorite local spots.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-utensils" style="font-style: normal; -webkit-text-stroke: 2px var(--primary-teal); color: transparent;"></i>
                            </div>
                            <h4 class="feature-title">Local Favorites</h4>
                            <p class="feature-description">Discover amazing restaurants in your neighborhood.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Growth Partner Section -->
    <section class="growth-section">
        <div class="container">
            <h2 class="section-title">
                Become a <span class="section-teal">Growth Partner</span>
                <i class="fas fa-arrow-trend-up" style="color: var(--primary-teal); margin-left: 10px;"></i>
            </h2>
            <p class="section-subtitle">
                Earn unlimited income by helping restaurants switch to a better delivery platform
            </p>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="growth-card">
                        <div class="growth-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h4 class="feature-title">Unlimited Earnings</h4>
                        <p class="feature-description">Start earning from every restaurant, the bigger the more you make!</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="growth-card">
                        <div class="growth-icon">
                            <i class="fas fa-ribbon"></i>
                        </div>
                        <h4 class="feature-title">Easy Sell</h4>
                        <p class="feature-description">We charge 12-18% vs competitors' 20-30%. Restaurants save thousands monthly.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="growth-card">
                        <div class="growth-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="feature-title">Full Support</h4>
                        <p class="feature-description">Get sales materials, training, and dedicated support to close more deals.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Restaurants Choose Section -->
    <section class="why-section">
        <div class="container">
            <div class="why-container">
                <div class="row">
                    <div class="col-lg-6">
                        <h3 class="section-title text-start">Why Restaurants Choose EatzHub</h3>
                        <ul class="why-list">
                            <li><i class="fas fa-check"></i> Save 40-60% on fees: 12-18% vs 20-30% competitors charge</li>
                            <li><i class="fas fa-check"></i> Keep more profit: A $50 order saves them $4-6 instantly</li>
                            <li><i class="fas fa-check"></i> No hidden fees: Transparent pricing, no surprises</li>
                            <li><i class="fas fa-check"></i> Easy switch: We handle the entire onboarding process</li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="cta-box">
                            <h4 class="cta-title">Start earning from every restaurant, the bigger the more you make!</h4>
                            <p class="cta-subtitle">Earn Recurring monthly commission!</p>
                            <button class="cta-btn">Apply Now - It's Free</button>
                            <p class="cta-small-text">Join hundreds of partners earning with EatzHub</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Rated Near You Section -->
@foreach ($sections as $section)
<section class="top-rated-section py-5" id="main-content">
    <div class="container">
        <!-- Section Header -->
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title text-start text-white">
                    {{ $section['title'] ?? __('Top Rated Near You') }}
                </h2>

                @isset($section['super_title'])
                    <p class="section-subtitle text-start text-white">
                        {{ $section['super_title'] }}
                    </p>
                @else
                    <p class="section-subtitle text-start text-white">
                        {{ __('Highly rated restaurants near you') }}
                    </p>
                @endisset
            </div>

            <div class="col-lg-6 text-end">
                <a href="{{ route('front') }}" class="view-all-btn">
                    {{ __('View All') }}
                </a>
            </div>
        </div>

        <!-- Restaurant Cards -->
        <div class="row mt-4">
            @isset($section['restorants'])
                @forelse ($section['restorants'] as $restorant)
                    <?php $link = route('vendor', ['alias' => $restorant->alias]); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="restaurant-card h-100">
                            <div class="restaurant-image"
                                 style="background-image: url('{{ $restorant->logom ?? config('global.restorant_details_image') }}');">
                                <div class="restaurant-rating">
                                    <i class="fas fa-star"></i>
                                    {{ number_format($restorant->averageRating, 1, '.', ',') }}
                                </div>
                            </div>

                            <div class="restaurant-info">
                                <div class="restaurant-cuisine">
                                    {{ optional($restorant->systemcategories->first())->name ?? __('Various cuisines') }}
                                </div>

                                <h5 class="restaurant-name">
                                    <a class="restaurant-cuisine" href="{{ $link }}">{{ $restorant->name }}</a>
                                </h5>

                                <p class="restaurant-desc">
                                    {{ Str::limit($restorant->description, 120, '...') }}
                                </p>

                                <div class="restaurant-footer">
                                    <span class="restaurant-price">
                                        {{ __('Minimum:') }} @money($restorant->minimum, config('settings.cashier_currency'), config('settings.do_convertion'))
                                    </span>

                                    <span class="restaurant-delivery">
                                        <i class="fas fa-clock"></i>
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
                        <div class="restaurant-card h-100">
                            <div class="restaurant-image"
                                 style="background-image: url('{{ $city->logo ?? config('global.restorant_details_image') }}');">
                            </div>

                            <div class="restaurant-info">
                                <div class="restaurant-cuisine">{{ __('City') }}</div>

                                <h5 class="restaurant-cuisine">
                                    <a href="{{ $link }}">{{ $city->name }}</a>
                                </h5>

                                <p class="restaurant-desc">
                                    {{ __('Discover restaurants and cuisines in') }} {{ $city->name }}
                                </p>

                                <div class="restaurant-footer">
                                    <a href="{{ $link }}" class="view-all-btn small">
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
    <section class="support-section">
        <div class="container">
            <h2 class="support-title">Ready to Start Earning?</h2>
            <p class="support-main-text">Start earning from every restaurant, the bigger the more you make!</p>
            <p class="support-subtitle">Earn Recurring monthly commission!</p>
            <button class="support-btn">Apply Now - It's Free</button>
            <p class="support-small-text">Join hundreds of partners earning with EatzHub</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-logo">EatzHub</div>
                    <div class="footer-tagline">The Future of Food Delivery</div>
                    <p class="footer-description">
                        The food delivery platform where restaurants keep 100% of order value.
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-column">
                        <h6>Company</h6>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">Press</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-column">
                        <h6>Support</h6>
                        <ul>
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Order Issues</a></li>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Safety</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-column">
                        <h6>For Restaurants</h6>
                        <ul>
                            <li><a href="#">Partner With Us</a></li>
                            <li><a href="#">Growth Partners</a></li>
                            <li><a href="#">Restaurant Hub</a></li>
                            <li><a href="#">API Documentation</a></li>
                            <li><a href="#">Marketing Tools</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="row">
                        <div class="col-6">
                            <div class="footer-column">
                                <h6>Popular Cities</h6>
                                <ul>
                                    <li><a href="#">San Francisco</a></li>
                                    <li><a href="#">New York</a></li>
                                    <li><a href="#">Los Angeles</a></li>
                                    <li><a href="#">Chicago</a></li>
                                    <li><a href="#">Seattle</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="footer-column">
                                <h6>Popular Cuisines</h6>
                                <ul>
                                    <li><a href="#">Italian</a></li>
                                    <li><a href="#">Chinese</a></li>
                                    <li><a href="#">Mexican</a></li>
                                    <li><a href="#">Japanese</a></li>
                                    <li><a href="#">Indian</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div>
                    © 2019 EatzHub. All rights reserved.
                </div>
                <div>
                    <a href="#">Terms of Service</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Cookie Policy</a>
                    <a href="#">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
