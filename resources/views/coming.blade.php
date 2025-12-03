<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon - EatzHub</title>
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

        .coming-soon-section {
            background: linear-gradient(135deg,
                rgba(32, 178, 170, 0.1) 0%,
                rgba(0, 139, 139, 0.05) 50%,
                rgba(255, 255, 255, 0.9) 100%),
                url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .coming-soon-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            z-index: 1;
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .countdown-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(32, 178, 170, 0.2);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(32, 178, 170, 0.15);
        }

        .countdown-item {
            background: linear-gradient(135deg, #20B2AA, #008B8B);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            min-width: 100px;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(32, 178, 170, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            border: 2px solid #20B2AA;
        }

        .notify-input {
            border: 2px solid #e9ecef;
            border-radius: 50px;
            padding: 15px 25px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .notify-input:focus {
            border-color: #20B2AA;
            box-shadow: 0 0 0 0.2rem rgba(32, 178, 170, 0.25);
        }

        .social-icon {
            width: 50px;
            height: 50px;
            background: rgba(32, 178, 170, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #20B2AA;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: #20B2AA;
            color: white;
            transform: translateY(-5px);
        }

        .progress-bar-custom {
            height: 8px;
            background: rgba(32, 178, 170, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #20B2AA, #008B8B);
            border-radius: 10px;
            width: 75%;
            animation: progress 2s ease-in-out;
        }

        @keyframes progress {
            from { width: 0%; }
            to { width: 75%; }
        }
    </style>
</head>
<body>
      <!-- Modern White Material Navbar START -->
    @include('layouts.navbars.navs.guest_new')
    <!-- Advanced Coming Soon Section -->
    <section class="coming-soon-section d-flex align-items-center justify-content-center">
        <div class="container content-wrapper">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <!-- Logo -->
                    <div class="mb-5 floating-animation">
                        <div class="d-flex justify-content-center align-items-center mb-4">
                            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center me-3"
                                 style="width:60px;height:60px;border:3px solid #20b2aa;font-size:2rem;color:#20b2aa;font-weight:bold;">
                                e
                            </div>
                            <h1 class="display-3 fw-bold m-0" style="color: #20B2AA;">EatzHub</h1>
                        </div>
                        <p class="lead text-muted fs-5">The Future of Food Delivery</p>
                    </div>

                    <!-- Main Content -->
                    <div class="mb-5">
                        <h2 class="display-2 fw-bold mb-4" style="color: #2C3E50;">
                            Something <span style="color: #20B2AA;">Amazing</span> is Coming
                        </h2>
                        <p class="lead text-muted fs-4 mb-5 mx-auto" style="max-width: 600px;">
                            We're working hard to bring you the next generation of food delivery experience. Stay tuned for the launch!
                        </p>
                    </div>

                    <!-- Countdown Timer -->
                    <div class="countdown-box p-5 mb-5 mx-auto" style="max-width: 800px;">
                        <h4 class="fw-bold mb-4 text-dark">Launching In</h4>
                        <div class="row justify-content-center g-4">
                            <div class="col-6 col-md-3">
                                <div class="countdown-item">
                                    <div class="display-4 fw-bold" id="days">00</div>
                                    <small>Days</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="countdown-item">
                                    <div class="display-4 fw-bold" id="hours">00</div>
                                    <small>Hours</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="countdown-item">
                                    <div class="display-4 fw-bold" id="minutes">00</div>
                                    <small>Minutes</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="countdown-item">
                                    <div class="display-4 fw-bold" id="seconds">00</div>
                                    <small>Seconds</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-5 mx-auto" style="max-width: 600px;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Development Progress</span>
                            <span class="fw-bold" style="color: #20B2AA;">75%</span>
                        </div>
                        <div class="progress-bar-custom">
                            <div class="progress-fill"></div>
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="row justify-content-center mb-5">
                        <div class="col-md-4 mb-4">
                            <div class="feature-icon">
                                <i class="fas fa-bolt fa-2x" style="color: #20B2AA;"></i>
                            </div>
                            <h5 class="fw-bold">Lightning Fast</h5>
                            <p class="text-muted">Quick delivery with real-time tracking</p>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="feature-icon">
                                <i class="fas fa-percent fa-2x" style="color: #20B2AA;"></i>
                            </div>
                            <h5 class="fw-bold">0% Commission</h5>
                            <p class="text-muted">Restaurants keep 100% of order value</p>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt fa-2x" style="color: #20B2AA;"></i>
                            </div>
                            <h5 class="fw-bold">Secure & Reliable</h5>
                            <p class="text-muted">Safe transactions and data protection</p>
                        </div>
                    </div>

                    <!-- Notify Form -->
                    <div class="card border-0 shadow-lg rounded-4 p-5 mx-auto mb-5 pulse-animation" style="max-width: 600px; background: rgba(255, 255, 255, 0.95);">
                        <h4 class="fw-bold mb-3 text-dark">Get Notified When We Launch</h4>
                        <p class="text-muted mb-4">Be the first to know when we go live and get exclusive early access.</p>
                        <form class="row g-3">
                            <div class="col-md-8">
                                <input type="email" class="form-control form-control-lg notify-input" placeholder="Enter your email address" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-lg w-100 rounded-pill fw-bold text-white border-0" style="background-color: #20B2AA; height: 58px;">
                                    Notify Me
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Social Links -->
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script>
    // Countdown Timer - 5 days from now
    function updateCountdown() {
        const launchDate = new Date();
        launchDate.setDate(launchDate.getDate() + 5); // 5 days from now
        launchDate.setHours(0, 0, 0, 0); // Set to midnight

        const now = new Date().getTime();
        const distance = launchDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById('days').textContent = days.toString().padStart(2, '0');
        document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
        document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>
</body>
</html>
