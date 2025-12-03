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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .support-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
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
    </style>
</head>

<body>
    <!-- Modern White Material Navbar START -->
    @include('layouts.navbars.navs.guest_new')


    <!-- Hero Section -->
    <!-- Why Restaurants Keep 100% Header Section -->
    <section class="py-5" style="
    background-image: linear-gradient(
        to bottom right,
        color-mix(in oklab, #20B2AA 20%, transparent),
        transparent
    );
">
        <div class="container">
            <div class="row justify-content-center mt-5 text-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Why Restaurants Keep 100%</h1>
                    <p class="lead text-muted mb-5">
                        We believe restaurants deserve to keep every dollar they earn. Here's how our zero-commission model works and why it's revolutionizing food delivery.
                    </p>
                    <button class="btn btn-lg px-5 py-3 rounded-pill fw-bold text-white border-0" style="background-color: #20B2AA;">
                        Get Started Today
                    </button>
                </div>
            </div>
        </div>
    </section>
    <!-- The Problem with Traditional Delivery Platforms Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">The Problem with Traditional Delivery Platforms</h1>
                    <p class="lead text-muted">Major delivery platforms are taking too much from restaurants</p>
                </div>
            </div>

            <div class="row">
                <!-- Commission Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="display-4 fw-bold mb-2" style="color: #20B2AA;">20–30%</div>
                            <h4 class="fw-bold text-dark mb-3">Commission</h4>
                            <ul class="list-unstyled text-start mb-4">
                                <li class="mb-2">Uber Eats, DoorDash, and Grubhub take up to 30% per order</li>
                            </ul>
                            <div class="border-top pt-3">
                                <div class="fw-bold fs-5" style="color: #20B2AA;">–$30</div>
                                <small class="text-muted">Lost on every $100 order</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden Fees Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="display-4 fw-bold mb-2" style="color: #20B2AA;">+5–10%</div>
                            <h4 class="fw-bold text-dark mb-3">Hidden Fees</h4>
                            <ul class="list-unstyled text-start mb-4">
                                <li class="mb-2">Marketing fees, delivery fees, and processing charges add up quickly</li>
                            </ul>
                            <div class="border-top pt-3">
                                <div class="fw-bold fs-5" style="color: #20B2AA;">+5-10%</div>
                                <small class="text-muted">Additional costs Beyond commission</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Razor-Thin Margins Card -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="display-4 fw-bold mb-2" style="color: #20B2AA;">5–10%</div>
                            <h4 class="fw-bold text-dark mb-3">Razor-Thin Margins</h4>
                            <ul class="list-unstyled text-start mb-4">
                                <li class="mb-2">Restaurants barely break even or lose money on delivery orders</li>
                            </ul>
                            <div class="border-top pt-3">
                                <div class="fw-bold fs-5" style="color: #20B2AA;">5-10%</div>
                                <small class="text-muted">Typical restaurant Profit margin</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- The EatzHub Solution Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <!-- Header Section -->
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">The EatzHub Solution</h1>
                    <p class="lead text-muted">A customer-funded model that puts restaurants first</p>
                    <hr class="my-5" style="border-color: #e9ecef;">
                    <h3 class="fw-bold mb-4">How It Works</h3>
                    <p class="text-muted mb-5">Our innovative approach to food delivery</p>
                </div>
            </div>

            <!-- Steps Section -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Step 1 -->
                    <div class="row align-items-center mb-5">
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background-color: #20B2AA;">
                                <span class="text-white fw-bold fs-4">1</span>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold mb-3">Customer: Pay a Small Service Fee</h4>
                            <p class="text-muted mb-0">
                                Instead of charging restaurants, we add a transparent service fee to customer orders. This fee covers our platform costs, payment processing, and support.
                            </p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="row align-items-center mb-5">
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background-color: #20B2AA;">
                                <span class="text-white fw-bold fs-4">2</span>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold mb-3">Restaurants Keep 100% of Order Value</h4>
                            <p class="text-muted mb-0">
                                Every dollar from the food order goes directly to the restaurant. No commissions, no hidden fees, no surprises.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background-color: #20B2AA;">
                                <span class="text-white fw-bold fs-4">3</span>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold mb-3">Everyone Wins</h4>
                            <p class="text-muted mb-0">
                                Restaurants maintain healthy profit margins, customers support local businesses directly, and we build a sustainable platform that serves everyone.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Benefits for Your Restaurant Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <!-- Header Section -->
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Benefits for Your Restaurant</h1>
                    <p class="lead text-muted">See the real impact of keeping 100% of your order value</p>
                    <hr class="my-5" style="border-color: #e9ecef;">
                </div>
            </div>

            <!-- Benefits Grid -->
            <div class="row">
                <!-- Maximize Profits -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-chart-line fa-3x" style="color: #20B2AA;"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #20B2AA;">Maximize Profits</h4>
                            <p class="text-muted mb-0">
                                Keep every dollar from food sales. A restaurant doing $50k/month in delivery saves $2,000–3,000 monthly.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Customer Loyalty -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-heart fa-3x" style="color: #20B2AA;"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #20B2AA;">Customer Loyalty</h4>
                            <p class="text-muted mb-0">
                                Customers love supporting restaurants directly. Build stronger relationships with your community.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Grow Your Business -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-rocket fa-3x" style="color: #20B2AA;"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #20B2AA;">Grow Your Business</h4>
                            <p class="text-muted mb-0">
                                Reinvest savings into better ingredients, staff wages, marketing or expanding your menu.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Simple Setup -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-cogs fa-3x" style="color: #20B2AA;"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #20B2AA;">Simple Setup</h4>
                            <p class="text-muted mb-0">
                                Get started in under 72 hours with full training and dedicated support from our team.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Transparent Pricing -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-eye fa-3x" style="color: #20B2AA;"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #20B2AA;">Transparent Pricing</h4>
                            <p class="text-muted mb-0">
                                No hidden fees, no surprise charges. What you see is what you get – 100% of your order value.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Predictable Costs -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-calendar-alt fa-3x" style="color: #20B2AA;"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #20B2AA;">Predictable Costs</h4>
                            <p class="text-muted mb-0">
                                No commission means predictable profit margins. Plan your business with confidence.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- See the Real Savings Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <!-- Header Section -->
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">See the Real Savings</h1>
                    <p class="lead text-muted">Compare what you'd keep with EatzHub vs traditional platforms</p>
                    <hr class="my-5" style="border-color: #e9ecef;">
                </div>
            </div>

            <!-- Comparison Section -->
            <div class="row justify-content-center">
                <!-- Traditional Platforms Column -->
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card h-100 border shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <h3 class="fw-bold mb-4">Traditional Platforms</h3>
                            <p class="text-muted mb-3">Uber Eats, DoorDash, GrubHub</p>

                            <div class="text-start mb-4">
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Monthly Delivery Sales</span>
                                    <span class="fw-bold">$10,000</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Commission (25% avg)</span>
                                    <span class="fw-bold text-danger">- $2,500</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Additional Fees (5%)</span>
                                    <span class="fw-bold text-danger">- $500</span>
                                </div>
                                <div class="d-flex justify-content-between py-2">
                                    <span class="fw-bold">You Keep</span>
                                    <span class="fw-bold">$7,000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EatzHub Column -->
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card h-100 border shadow-sm rounded-4" style="border-color: #20B2AA !important;">
                        <div class="card-body text-center p-4">
                            <h3 class="fw-bold mb-4" style="color: #20B2AA;">EatzHub</h3>
                            <p class="text-muted mb-3">Zero commission model</p>

                            <div class="text-start mb-4">
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Monthly Delivery Sales</span>
                                    <span class="fw-bold">$10,000</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Commission</span>
                                    <span class="fw-bold" style="color: #20B2AA;">$0</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Hidden Fees</span>
                                    <span class="fw-bold" style="color: #20B2AA;">$0</span>
                                </div>
                                <div class="d-flex justify-content-between py-2">
                                    <span class="fw-bold">You Keep</span>
                                    <span class="fw-bold" style="color: #20B2AA;">$10,000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Savings Summary -->
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8 text-center">
                    <div class="card border-0 p-5 rounded-4" style="
            background-image: linear-gradient(
                to bottom right in oklab,
                color-mix(in oklab, #20B2AA 20%, transparent),
                transparent
            );
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        ">
                        <div class="display-3 fw-bold mb-3" style="color: #20B2AA;">$3,000/month</div>
                        <h3 class="fw-bold mb-2">Extra Profit with EatzHub</h3>
                        <p class="lead text-muted mb-0">That's $36,000 per year back in your pocket</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
