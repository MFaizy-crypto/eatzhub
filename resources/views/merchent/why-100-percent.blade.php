@extends('layouts.front', ['class' => ''])

@section('content')
<style>
    @media (max-width: 991px) {
        .hero-title { font-size: 3rem !important; }
        .section-title { font-size: 2.5rem !important; }
        .savings-amount { font-size: 2.5rem !important; }
        .support-title { font-size: 3rem !important; }
        .support-subtitle { font-size: 2rem !important; }
        .support-text { font-size: 1.3rem !important; }
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 2.5rem !important; }
        .section-title { font-size: 2rem !important; }
        .savings-amount { font-size: 2rem !important; }
        .support-title { font-size: 2rem !important; }
        .support-subtitle { font-size: 1.5rem !important; }
        .support-text { font-size: 1.1rem !important; }
    }
</style>


<body>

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
                    <h1 class="hero-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem;">
                        Why Restaurants Keep 100%
                    </h1>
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
                    <h1 class="section-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
                        The Problem with Traditional Delivery Platforms
                    </h1>
                    <p class="lead text-muted">Major delivery platforms are taking too much from restaurants</p>
                </div>
            </div>

            <div class="row">
    <!-- Commission Card -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div style="background: white; border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); height: 100%;">
            <div style="padding: 1.5rem; text-align: center;">
                <div style="font-size: 3.5rem; font-weight: 700; margin-bottom: 0.5rem; color: #20B2AA;">20–30%</div>
                <h4 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: #2C3E50; margin-bottom: 1rem;">Commission</h4>
                <ul style="list-style: none; padding-left: 0; text-align: left; margin-bottom: 1.5rem;">
                    <li style="margin-bottom: 0.5rem;">Uber Eats, DoorDash, and Grubhub take up to 30% per order</li>
                </ul>
                <div style="border-top: 1px solid #dee2e6; padding-top: 1rem;">
                    <div style="font-weight: 700; font-size: 1.25rem; color: #20B2AA;">–$30</div>
                    <small style="color: #6c757d;">Lost on every $100 order</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden Fees Card -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div style="background: white; border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); height: 100%;">
            <div style="padding: 1.5rem; text-align: center;">
                <div style="font-size: 3.5rem; font-weight: 700; margin-bottom: 0.5rem; color: #20B2AA;">+5–10%</div>
                <h4 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: #2C3E50; margin-bottom: 1rem;">Hidden Fees</h4>
                <ul style="list-style: none; padding-left: 0; text-align: left; margin-bottom: 1.5rem;">
                    <li style="margin-bottom: 0.5rem;">Marketing fees, delivery fees, and processing charges add up quickly</li>
                </ul>
                <div style="border-top: 1px solid #dee2e6; padding-top: 1rem;">
                    <div style="font-weight: 700; font-size: 1.25rem; color: #20B2AA;">+5-10%</div>
                    <small style="color: #6c757d;">Additional costs Beyond commission</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Razor-Thin Margins Card -->
    <div class="col-lg-4 col-md-6 col-12 mb-4">
        <div style="background: white; border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); height: 100%;">
            <div style="padding: 1.5rem; text-align: center;">
                <div style="font-size: 3.5rem; font-weight: 700; margin-bottom: 0.5rem; color: #20B2AA;">5–10%</div>
                <h4 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: #2C3E50; margin-bottom: 1rem;">Razor-Thin Margins</h4>
                <ul style="list-style: none; padding-left: 0; text-align: left; margin-bottom: 1.5rem;">
                    <li style="margin-bottom: 0.5rem;">Restaurants barely break even or lose money on delivery orders</li>
                </ul>
                <div style="border-top: 1px solid #dee2e6; padding-top: 1rem;">
                    <div style="font-weight: 700; font-size: 1.25rem; color: #20B2AA;">5-10%</div>
                    <small style="color: #6c757d;">Typical restaurant Profit margin</small>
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
            <!-- Header Section -->
            <div class="row justify-content-center text-center mb-5">
    <div class="col-lg-8 col-12">
        <h1 class="section-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
            The EatzHub Solution
        </h1>
        <p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d; margin-bottom: 0;">
            A customer-funded model that puts restaurants first
        </p>
        <hr style="border: none; border-top: 1px solid #e9ecef; margin: 3rem 0;">
        <h3 style="font-family: 'Poppins', sans-serif; font-size: 1.75rem; font-weight: 700; margin-bottom: 1.5rem;">
            How It Works
        </h3>
        <p style="font-family: 'Poppins', sans-serif; color: #6c757d; margin-bottom: 3rem;">
            Our innovative approach to food delivery
        </p>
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
                    <h1 class="section-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
                        Benefits for Your Restaurant
                    </h1>
                    <p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d;">
                        See the real impact of keeping 100% of your order value
                    </p>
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
                   <h1 class="section-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
                        See the Real Savings
                    </h1>
                    <p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d;">
                        Compare what you'd keep with EatzHub vs traditional platforms
                    </p>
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
                      <div class="savings-amount" style="font-family: 'Poppins', sans-serif; font-size: 3rem; font-weight: 700; margin-bottom: 1rem; color: #20B2AA;">
    $3,000/month
</div>
<h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; margin-bottom: 0.5rem;">
    Extra Profit with EatzHub
</h3>
<p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d; margin-bottom: 0;">
    That's $36,000 per year back in your pocket
</p>
                    </div>
                </div>
            </div>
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
