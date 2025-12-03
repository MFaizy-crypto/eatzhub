@extends('layouts.front', ['class' => ''])

@section('content')
<style>
    @media (max-width: 991px) {
        .hero-title { font-size: 3rem !important; }
        .section-title { font-size: 2.5rem !important; }
        .support-title { font-size: 3rem !important; }
        .support-subtitle { font-size: 2rem !important; }
        .support-text { font-size: 1.3rem !important; }
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 2.5rem !important; }
        .section-title { font-size: 2rem !important; }
        .support-title { font-size: 2rem !important; }
        .support-subtitle { font-size: 1.5rem !important; }
        .support-text { font-size: 1.1rem !important; }
    }
</style>

<body>

    <!-- Hero Section -->
<!-- FAQ Hero Section -->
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
                <h2 class="hero-title section-title" style="font-family: 'Poppins', sans-serif; font-weight: 700; margin-bottom: 1.5rem;">
    Frequently Asked Questions
</h2>
<p style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; color: #6c757d; margin-bottom: 3rem;">
    Everything you need to know about partnering with EatzHub
</p>
<button style="background-color: #20B2AA; color: white; border: none; border-radius: 50rem; padding: 1rem 3rem; font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.1rem; cursor: pointer;">
    Ready to Get Started?
</button>
            </div>
        </div>
    </div>
</section>
 <!-- Getting Started FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Getting Started</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How long does it take to get started with EatzHub?</h4>
                        <p class="text-muted mb-0">
                            Most restaurants are up and running within 72 hours. Our team provides full setup, training, and support to ensure a smooth onboarding process. We handle menu digitization, tablet setup, and staff training.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What do I need to sign up?</h4>
                        <p class="text-muted mb-0">
                            You'll need your business license, EIN/tax ID, bank account information for payouts, and your current menu. Our team will guide you through the entire process and help with any documentation.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Is there a contract or commitment period?</h4>
                        <p class="text-muted mb-0">
                            No. There are no long-term contracts or commitments. You can pause or cancel your account at any time with no penalties or fees.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Do you provide training for my staff?</h4>
                        <p class="text-muted mb-0">
                            Yes! We provide comprehensive training for your entire team, including how to use the tablet, manage orders, handle customer issues, and optimize your menu. Training is included at no extra cost.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing & Fees FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Pricing &amp; Fees</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How does the 0% commission model work?</h4>
                        <p class="text-muted mb-0">
                            Instead of charging restaurants a commission, we add a small service fee to customer orders. This means you keep 100% of your food sales while we maintain a sustainable platform. Customers appreciate the transparency and supporting local businesses directly.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Are there any hidden fees?</h4>
                        <p class="text-muted mb-0">
                            No hidden fees whatsoever. The only cost you'll see is standard payment processing fees (around 2.8% + $0.30 per transaction), which is industry standard and goes directly to the payment processor, not to EatzHub.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How much can I save compared to other platforms?</h4>
                        <p class="text-muted mb-0">
                            Most restaurants save $1,500–$3,000 per month compared to platforms like Uber Eats and DoorDash. A restaurant doing $10,000 in monthly delivery sales saves approximately $2,500/month or $30,000/year.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">When do I receive my payments?</h4>
                        <p class="text-muted mb-0">
                            Payments are deposited directly to your bank account within 2–3 business days of each order. You can track all payments in real-time through your dashboard.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Operations FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Operations</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How do I receive orders?</h4>
                        <p class="text-muted mb-0">
                            Orders come through a tablet we provide (included free). You'll receive instant notifications for new orders, and you can manage everything from the tablet. Orders also sync with your existing POS system if you have one.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Can I update my menu anytime?</h4>
                        <p class="text-muted mb-0">
                            Yes! You have full control over your menu through the dashboard. Add items, update prices, mark items as sold out, or create special promotions anytime. Changes go live instantly.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What if I need to pause orders temporarily?</h4>
                        <p class="text-muted mb-0">
                            You can pause orders anytime through the tablet or dashboard. This is useful during busy periods, staff shortages, or when you need to close temporarily. Simply toggle orders back on when you're ready.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How do I handle customer issues or complaints?</h4>
                        <p class="text-muted mb-0">
                            Our 24/7 support team handles all customer service issues. If there's a problem with an order, customers contact us, and we work with you to resolve it. You're never left dealing with difficult situations alone.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Delivery & Logistics FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Delivery &amp; Logistics</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Do you provide delivery drivers?</h4>
                        <p class="text-muted mb-0">
                            Yes! We have a network of reliable delivery drivers ready to pick up and deliver orders. You don't need to worry about hiring or managing delivery staff.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Can I use my own delivery drivers?</h4>
                        <p class="text-muted mb-0">
                            If you have your own delivery team, you can use them for EatzHub orders. This gives you more control and can save on delivery costs.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What's the delivery radius?</h4>
                        <p class="text-muted mb-0">
                            Standard delivery radius is 5 miles from your restaurant. We can adjust this based on your preferences and location. You have full control over your delivery zone.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How do you ensure food quality during delivery?</h4>
                        <p class="text-muted mb-0">
                            Our drivers are trained in food safety and use insulated bags to maintain temperature. We also track delivery times and customer feedback to ensure quality standards are met.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Marketing & Growth FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Marketing &amp; Growth</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How will customers find my restaurant?</h4>
                        <p class="text-muted mb-0">
                            Your restaurant appears in the EatzHub app and website, searchable by cuisine, location, and ratings. We also promote new restaurants, run marketing campaigns, and help you build your customer base.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Can I run my own promotions?</h4>
                        <p class="text-muted mb-0">
                            Yes! You can create promotions, discounts, and special offers anytime through your dashboard. You control the terms, duration, and which items are included.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Do you help with marketing?</h4>
                        <p class="text-muted mb-0">
                            We provide marketing support including professional food photography, social media assets, email campaigns, and featured placements in the app. Our goal is to help you grow your delivery business.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How do customer reviews work?</h4>
                        <p class="text-muted mb-0">
                            Customers can rate and review their orders. Positive reviews help boost your visibility in the app. We monitor reviews and help you address any concerns to maintain high ratings.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Support & Technology FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Support &amp; Technology</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What kind of support do you provide?</h4>
                        <p class="text-muted mb-0">
                            We offer 24/7 phone, email, and chat support for both you and your customers. Our dedicated restaurant support team is always available to help with technical issues, order problems, or any questions.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What if the tablet stops working?</h4>
                        <p class="text-muted mb-0">
                            We provide immediate technical support and can send a replacement tablet if needed. You can also access orders through any web browser as a backup.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Does EatzHub integrate with my POS system?</h4>
                        <p class="text-muted mb-0">
                            We integrate with most major POS systems including Square, Toast, Clover, and others. Orders flow directly into your POS, eliminating double entry and reducing errors.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Can I see analytics and reports?</h4>
                        <p class="text-muted mb-0">
                            Yes! Your dashboard includes detailed analytics on sales, popular items, peak hours, customer demographics, and more. Use these insights to optimize your menu and operations.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Comparison to Competitors FAQ Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h1 class="section-title display-4 fw-bold mb-3">Comparison to Competitors</h1>
                <hr class="my-5" style="border-color: #e9ecef;">
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Question 1 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">How is EatzHub different from Uber Eats and DoorDash?</h4>
                        <p class="text-muted mb-0">
                            The main difference is our 0% commission model. While competitors charge 20–30% commission plus additional fees, we charge restaurants nothing. You keep 100% of your order value, which means significantly higher profits.
                        </p>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Can I use EatzHub alongside other platforms?</h4>
                        <p class="text-muted mb-0">
                            Yes! Many restaurants use EatzHub alongside other platforms. However, once you see the savings, most restaurants make EatzHub their primary platform and reduce or eliminate other services.
                        </p>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Will I get fewer orders on EatzHub?</h4>
                        <p class="text-muted mb-0">
                            While we're growing our customer base, restaurants typically see strong order volume because customers love supporting businesses that keep more of their money. Plus, you can promote your EatzHub presence to your existing customers.
                        </p>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card mb-4 border-0 rounded-4" style="
                    background-color: white;
                    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
                ">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">What about customer reach?</h4>
                        <p class="text-muted mb-0">
                            We're rapidly expanding in major cities. Our customers are loyal and order frequently because they know their money goes directly to restaurants. Quality over quantity leads to better long-term growth.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Still Have Questions Section -->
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
                <h2 class="display-4 fw-bold mb-3">Still Have Questions?</h2>
                <p class="lead text-muted fs-4 mb-5">
                    Our team is here to help you make the best decision for your restaurant
                </p>

                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                    <button class="btn btn-lg px-4 py-3 rounded-pill fw-bold text-white border-0" style="background-color: #20B2AA;">
                        Contact Support
                    </button>
                    <button class="btn btn-lg px-4 py-3 rounded-pill fw-bold text-white border-0" style="background-color: #20B2AA;">
                        Start Application
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Ready to Support Section -->
    <section style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); padding: 5rem 0; color: white; text-align: center; box-shadow: 0 10px 30px rgba(32, 178, 170, 0.3);">
        <div style="max-width: 1140px; margin: 0 auto; padding: 0 15px;">
            <h2 class="support-title" style="font-family: 'Poppins', sans-serif; font-weight: 700; margin-bottom: 2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1); color: #FFFFFF !important;">
                Ready to Start Earning?
            </h2>
            <p class="support-subtitle" style="font-family: 'Poppins', sans-serif; font-weight: 700; margin-bottom: 1.5rem;">
                Start earning from every restaurant, the bigger the more you make!
            </p>
            <p class="support-text" style="font-family: 'Poppins', sans-serif; font-weight: 600; margin-bottom: 2rem; opacity: 0.95;">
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
