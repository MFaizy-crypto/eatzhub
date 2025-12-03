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
           <div class="col-lg-8 col-12">
    <h1 class="hero-title" style="font-family: 'Poppins', sans-serif; font-size: 3rem; font-weight: 700; margin-bottom: 1.5rem; line-height: 1.2;">
        Simple,<br>
        <span style="color: #20B2AA;">Transparent Pricing</span>
    </h1>
    <p style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; color: #6c757d; line-height: 1.6;">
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
                        <h3 class="section-title fw-bold mb-3">Uber Eats</h3>
                        <p class="text-muted mb-3">Traditional commission model</p>
                        <div style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #20B2AA;">
                            15–30%
                        </div>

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
                        <h3 class="section-title fw-bold mb-3">DoorDash</h3>
                        <p class="text-muted mb-3">Traditional commission model</p>
                        <div style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #20B2AA;">15–30%</div>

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
                        <h3 class="section-title fw-bold mb-3" style="color: #20B2AA;">EatzHub</h3>
                        <p class="text-muted mb-3">Zero commission model</p>
                        <div style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #20B2AA;">0%</div>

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
               <h1 class="section-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
    Everything You Need, Included
</h1>
<p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d;">
    No extra charges for essential features
</p>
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
                <h2 class="section-title" style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
    Calculate Your Savings
</h2>
<p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d; margin-bottom: 3rem;">
    See how much you could save by switching to EatzHub
</p>

                <div class="row justify-content-center">
                    <div class="col-md-8">
                       <div style="background: white; border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); padding: 3rem; text-align: center;">
    <div class="savings-amount" style="font-family: 'Poppins', sans-serif; font-size: 5rem; font-weight: 700; margin-bottom: 0.5rem; color: #20B2AA;">
        $10,000
    </div>
    <div style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; color: #20B2AA;">
        $2,500
    </div>
    <div style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; font-weight: 700; color: #2C3E50;">
        Saved Every Month
    </div>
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
                <h1 style="font-family: 'Poppins', sans-serif; font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem;">
    Pricing Questions
</h1>
<p style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; color: #6c757d;">
    Common questions about our pricing model
</p>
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
