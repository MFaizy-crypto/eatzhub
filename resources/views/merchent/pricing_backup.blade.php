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
    <!-- Simple Transparent Pricing Hero Section -->
<section class="py-5" style="
    background-image: linear-gradient(
        to bottom right in oklab,
        color-mix(in oklab, #20B2AA 15%, transparent),
        transparent
    );
">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-4">
                    Simple,<br>
                    <span style="color: #20B2AA;">Transparent Pricing</span>
                </h1>
                <p class="lead text-muted fs-4">
                    No hidden fees. No surprises. Just honest pricing that lets you keep 100% of your order value.
                </p>
            </div>
        </div>
    </div>
</section>
  <!-- Pricing Comparison Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <!-- Uber Eats Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border shadow-sm rounded-4">
                    <div class="card-body text-center p-4">
                        <h3 class="fw-bold mb-3">Uber Eats</h3>
                        <p class="text-muted mb-3">Traditional commission model</p>
                        <div class="display-4 fw-bold mb-4" style="color: #20B2AA;">15–30%</div>

                        <h5 class="fw-bold mb-3">Commission per order</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>15–30% commission on every order</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Marketing fees (up to 15%)</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Delivery fees passed to customers</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Processing fees (2–3%)</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Chargeback fees</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- DoorDash Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border shadow-sm rounded-4">
                    <div class="card-body text-center p-4">
                        <h3 class="fw-bold mb-3">DoorDash</h3>
                        <p class="text-muted mb-3">Traditional commission model</p>
                        <div class="display-4 fw-bold mb-4" style="color: #20B2AA;">15–30%</div>

                        <h5 class="fw-bold mb-3">Commission per order</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>15–30% commission on every order</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Promotional fees</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Delivery fees passed to customers</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Payment processing fees</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Tablet rental fees</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- EatzHub Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border shadow-sm rounded-4" style="border-color: #20B2AA !important;">
                    <div class="card-body text-center p-4">
                        <h3 class="fw-bold mb-3" style="color: #20B2AA;">EatzHub</h3>
                        <p class="text-muted mb-3">Zero commission model</p>
                        <div class="display-4 fw-bold mb-4" style="color: #20B2AA;">0%</div>

                        <h5 class="fw-bold mb-3">Commission per order</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Keep 100% of order value</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>No marketing fees</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>No hidden charges</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Free tablet & equipment</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>24/7 dedicated support</li>
                        </ul>

                        <!-- Get Started Button -->
                        <div class="mt-4 pt-3 border-top">
                            <button class="btn btn-lg w-100 rounded-pill fw-bold text-white border-0" style="background-color: #20B2AA;">
                                Get Started
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

   <!-- Everything You Need, Included Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Everything You Need, Included</h1>
                <p class="lead text-muted">No extra charges for essential features</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Online ordering platform</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Mobile app presence</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Order management system</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Real-time order tracking</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Customer support</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Menu management tools</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Analytics dashboard</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Marketing materials</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Training & onboarding</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Payment processing</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Tablet & equipment</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #20B2AA; font-size: 1.2rem;"></i>
                                <span>Regular platform updates</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Calculate Your Savings Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="display-4 fw-bold mb-3">Calculate Your Savings</h2>
                <p class="lead text-muted mb-5">See how much you could save by switching to EatzHub</p>

                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm rounded-4 p-5">
                            <div class="display-1 fw-bold mb-2" style="color: #20B2AA;">$10,000</div>
                            <div class="display-4 fw-bold mb-4" style="color: #20B2AA;">$2,500</div>
                            <div class="h4 fw-bold text-dark">Saved Every Month</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Questions Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Pricing Questions</h1>
                <p class="lead text-muted">Common questions about our pricing model</p>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: #f8fafc;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How can you afford to charge 0% commission?</h4>
                        <p class="text-muted mb-0">
                            We add a small, transparent service fee to customer orders instead of charging restaurants. This customer-funded model allows restaurants to keep 100% of their order value while we maintain a sustainable platform.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: #f8fafc;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Are there any setup fees or monthly charges?</h4>
                        <p class="text-muted mb-0">
                            No. There are no setup fees, monthly fees, or hidden charges. You only pay for the payment processing (standard credit card fees), which is the same across all platforms.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: #f8fafc;
                    background-color: #f8fafc;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What about payment processing fees?</h4>
                        <p class="text-muted mb-0">
                            Standard payment processing fees (around 2.8% + $0.30 per transaction) apply, which is industry standard and the same you'd pay with any payment processor. This goes directly to the payment processor, not to EatzHub.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: #f8fafc;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Can I cancel anytime?</h4>
                        <p class="text-muted mb-0">
                            Yes. There are no long-term contracts or cancellation fees. You can pause or cancel your account at any time with no penalties.
                        </p>
                    </div>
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
