 <style>
     :root {
            --primary-teal: #20B2AA;
            --dark-teal: #008B8B;
            --light-teal: #E0FFFF;
            --dark-gray: #2C3E50;
            --light-gray: #7F8C8D;
            --white: #FFFFFF;
        }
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
 </style>

 <footer class="bg-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <!-- Updated Footer Logo - Same as Navbar -->
                <!-- <div class="d-flex flex-column align-items-start">
                    <div class="d-flex align-items-center mb-2">
                        <div class="me-2 rounded-circle bg-white d-flex align-items-center justify-content-center" style="width:34px;height:34px;border:3px solid #20b2aa;font-size:1.6rem;color:#20b2aa;font-weight:bold;">e</div>
                        <span class="fw-bold fs-4 lh-sm" style="color:#222;">EatzHub</span>
                    </div>
                    <div style="font-size:0.91rem;color:#21b2aa;font-weight:500;line-height:1.0;margin-left:2px;">The Future of Food Delivery</div>
                </div> -->
                <div class="d-flex flex-column align-items-start me-4" style="min-width:170px;">
                    <a href="/" class="text-decoration-none">
                        <div class="d-flex align-items-center">
                            <img src="/logo/eatzhub.png" alt="EatzHub Logo" class="me-2" style="height: 40px; width: auto;">
                        </div>

                    </a>
                </div>
                <p class="text-muted small mb-3 mt-2">
                    The food delivery platform where restaurants keep 100% of order value.
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-linkedin fa-lg"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold text-dark mb-3">Company</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Careers</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Press</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Blog</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold text-dark mb-3">Support</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Help Center</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Order Issues</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Contact Us</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Safety</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold text-dark mb-3">For Restaurants</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Partner With Us</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Growth Partners</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Restaurant Hub</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">API Documentation</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Marketing Tools</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="row">
                    <div class="col-6">
                        <h6 class="fw-bold text-dark mb-3">Popular Cities</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">San Francisco</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">New York</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Los Angeles</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Chicago</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Seattle</a></li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <h6 class="fw-bold text-dark mb-3">Popular Cuisines</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Italian</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Chinese</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Mexican</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Japanese</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Indian</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-top pt-4 mt-4 d-md-flex justify-content-between align-items-center">
            <div class="text-muted small mb-2 mb-md-0">
                © 2019 EatzHub. All rights reserved.
            </div>
            <div class="d-flex flex-wrap gap-3">
                <a href="#" class="text-muted small text-decoration-none">Terms of Service</a>
                <a href="#" class="text-muted small text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-muted small text-decoration-none">Cookie Policy</a>
                <a href="#" class="text-muted small text-decoration-none">Accessibility</a>
            </div>
        </div>
    </div>
</footer>
