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
                <h1 class="display-3 fw-bold mb-4">Frequently Asked Questions</h1>
                <p class="lead text-muted fs-4 mb-5">
                    Everything you need to know about partnering with EatzHub
                </p>
                <button class="btn btn-lg px-5 py-3 rounded-pill fw-bold text-white border-0" style="background-color: #20B2AA;">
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
                <h1 class="display-4 fw-bold mb-3">Getting Started</h1>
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
                <h1 class="display-4 fw-bold mb-3">Pricing & Fees</h1>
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
                <h1 class="display-4 fw-bold mb-3">Operations</h1>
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
                <h1 class="display-4 fw-bold mb-3">Delivery & Logistics</h1>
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
                <h1 class="display-4 fw-bold mb-3">Marketing & Growth</h1>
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
                <h1 class="display-4 fw-bold mb-3">Support & Technology</h1>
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
                <h1 class="display-4 fw-bold mb-3">Comparison to Competitors</h1>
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
