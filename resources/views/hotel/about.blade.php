@extends('layouts.hotel')

@section('title', 'About Luxury Hotel')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section position-relative overflow-hidden"
        style="background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 100%), url('{{ asset('assets/img/banner/hero-bg.jpg') }}');">
        <div class="container position-relative">
            <div class="hero-content text-white text-center py-5">
                <div class="animate__animated animate__fadeInUp">
                    <h1 class="display-3 mb-4 fw-bold">About <span class="text-primary">Luxury Hotel</span></h1>
                    <p class="lead fs-4 mb-4">Experience the pinnacle of luxury and hospitality</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('rooms') }}" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="fas fa-bed me-2"></i>Explore Rooms
                        </a>
                        <a href="#story" class="btn btn-outline-light btn-lg px-4 py-3">
                            <i class="fas fa-book-open me-2"></i>Our Story
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Decorative Elements -->
        <div class="hero-decoration">
            <div class="floating-shape shape-1"></div>
            <div class="floating-shape shape-2"></div>
            <div class="floating-shape shape-3"></div>
        </div>
    </section>

    <!-- About Content -->
    <div class="container py-5">
        <div id="story" class="row align-items-center mb-5 py-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="story-content">
                    <div class="section-title mb-4">
                        <span class="badge bg-primary mb-2 px-3 py-2">Our Legacy</span>
                        <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                    </div>
                    <p class="lead text-muted mb-4">Founded in 1990, Luxury Hotel has been providing exceptional hospitality
                        services for over three decades.</p>
                    <div class="story-timeline">
                        <div class="timeline-item mb-4">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">1990 - The Beginning</h5>
                                <p class="text-muted">Started as a small boutique hotel with just 20 rooms, focusing on
                                    personalized service.</p>
                            </div>
                        </div>
                        <div class="timeline-item mb-4">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">2010 - Expansion</h5>
                                <p class="text-muted">Grew into one of the most prestigious hotel chains with multiple
                                    locations nationwide.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h5 class="fw-bold">2024 - Excellence Today</h5>
                                <p class="text-muted">Setting new standards in luxury hospitality with world-class amenities
                                    and service.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="story-image-container position-relative">
                    <img src="{{ asset('assets/img/about/img-2-1.jpg') }}" alt="Hotel Lobby"
                        class="img-fluid rounded-3 shadow-lg main-image">
                    <div class="floating-card bg-white p-3 rounded-3 shadow-lg position-absolute">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-primary text-white me-3">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">5-Star Rated</h6>
                                <small class="text-muted">Since 2015</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="mission-vision-section mb-5">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="mission-card card h-100 border-0 shadow-lg hover-lift">
                        <div class="card-body text-center p-5 position-relative overflow-hidden">
                            <div class="card-bg-pattern"></div>
                            <div class="icon-wrapper mb-4">
                                <div class="icon-circle bg-primary text-white mx-auto mb-3">
                                    <i class="fas fa-bullseye fa-3x"></i>
                                </div>
                            </div>
                            <h3 class="card-title fw-bold mb-4">Our Mission</h3>
                            <p class="card-text lead">To provide unparalleled luxury experiences through exceptional
                                service,
                                exquisite accommodations, and attention to every detail, creating memorable stays for our
                                guests.</p>
                            <div class="card-accent-line"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="vision-card card h-100 border-0 shadow-lg hover-lift">
                        <div class="card-body text-center p-5 position-relative overflow-hidden">
                            <div class="card-bg-pattern"></div>
                            <div class="icon-wrapper mb-4">
                                <div class="icon-circle bg-success text-white mx-auto mb-3">
                                    <i class="fas fa-eye fa-3x"></i>
                                </div>
                            </div>
                            <h3 class="card-title fw-bold mb-4">Our Vision</h3>
                            <p class="card-text lead">To be recognized globally as the premier luxury hotel brand, setting
                                new
                                standards in hospitality and creating extraordinary experiences that guests cherish forever.
                            </p>
                            <div class="card-accent-line"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="values-section text-center mb-5 py-5">
            <div class="container">
                <div class="section-title mb-5">
                    <span class="badge bg-secondary mb-3 px-3 py-2">Our Foundation</span>
                    <h2 class="display-5 fw-bold mb-4">Our Core Values</h2>
                    <p class="lead text-muted">The principles that guide everything we do</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="value-card card h-100 border-0 shadow-sm hover-lift">
                            <div class="card-body p-4 text-center">
                                <div class="value-icon-wrapper mb-4">
                                    <div
                                        class="icon-bg bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                        <i class="fas fa-heart fa-3x text-primary"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-3">Excellence</h5>
                                <p class="text-muted mb-0">Striving for perfection in everything we do</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="value-card card h-100 border-0 shadow-sm hover-lift">
                            <div class="card-body p-4 text-center">
                                <div class="value-icon-wrapper mb-4">
                                    <div
                                        class="icon-bg bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                        <i class="fas fa-hands-helping fa-3x text-success"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-3">Service</h5>
                                <p class="text-muted mb-0">Anticipating and exceeding guest expectations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="value-card card h-100 border-0 shadow-sm hover-lift">
                            <div class="card-body p-4 text-center">
                                <div class="value-icon-wrapper mb-4">
                                    <div
                                        class="icon-bg bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                        <i class="fas fa-leaf fa-3x text-info"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-3">Sustainability</h5>
                                <p class="text-muted mb-0">Committing to environmental responsibility</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="value-card card h-100 border-0 shadow-sm hover-lift">
                            <div class="card-body p-4 text-center">
                                <div class="value-icon-wrapper mb-4">
                                    <div
                                        class="icon-bg bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                        <i class="fas fa-users fa-3x text-warning"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-3">Community</h5>
                                <p class="text-muted mb-0">Supporting and engaging with local communities</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Awards -->
        <div class="bg-light py-5 rounded">
            <div class="container">
                <h2 class="text-center mb-4">Awards & Recognition</h2>
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="award-item p-4">
                            <i class="fas fa-award fa-3x text-warning mb-2"></i>
                            <h5>Best Luxury Hotel 2023</h5>
                            <p class="text-muted">International Hotel Awards</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="award-item p-4">
                            <i class="fas fa-star fa-3x text-warning mb-2"></i>
                            <h5>5-Star Rating</h5>
                            <p class="text-muted">AAA Diamond Awards</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="award-item p-4">
                            <i class="fas fa-trophy fa-3x text-warning mb-2"></i>
                            <h5>Excellence in Service</h5>
                            <p class="text-muted">Hospitality Excellence Awards</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="award-item p-4">
                            <i class="fas fa-medal fa-3x text-warning mb-2"></i>
                            <h5>Green Hotel Certified</h5>
                            <p class="text-muted">Eco-Tourism Council</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-section bg-gradient-primary text-white py-5 animate-on-scroll">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number display-4 fw-bold mb-2" data-target="150">0</div>
                        <h5 class="fw-bold mb-2">Luxury Rooms</h5>
                        <p class="mb-0 opacity-75">Spacious accommodations</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number display-4 fw-bold mb-2" data-target="24">0</div>
                        <h5 class="fw-bold mb-2">Concierge Service</h5>
                        <p class="mb-0 opacity-75">Always at your service</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number display-4 fw-bold mb-2" data-target="98">0</div>
                        <h5 class="fw-bold mb-2">Guest Satisfaction</h5>
                        <p class="mb-0 opacity-75">Exceptional service rating</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number display-4 fw-bold mb-2" data-target="30">0</div>
                        <h5 class="fw-bold mb-2">Years Experience</h5>
                        <p class="mb-0 opacity-75">In hospitality industry</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="testimonials-section py-5 position-relative">
        <div class="container">
            <div class="section-title text-center mb-5">
                <span class="badge bg-primary mb-3 px-3 py-2">Guest Reviews</span>
                <h2 class="display-5 fw-bold mb-4">What Our Guests Say</h2>
                <p class="lead text-muted">Real experiences from our valued guests</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card card h-100 border-0 shadow-lg hover-lift">
                        <div class="card-body p-4">
                            <div class="quote-icon mb-3">
                                <i class="fas fa-quote-left fa-2x text-primary opacity-25"></i>
                            </div>
                            <div class="stars mb-3">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                            </div>
                            <p class="card-text lead mb-4">"Absolutely stunning hotel with exceptional service. The room was
                                luxurious
                                and the staff went above and beyond to make our stay memorable."</p>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-3">

                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Emily Rodriguez</h6>
                                    <small class="text-muted">Business Traveler</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card card h-100 border-0 shadow-lg hover-lift">
                        <div class="card-body p-4">
                            <div class="quote-icon mb-3">
                                <i class="fas fa-quote-left fa-2x text-success opacity-25"></i>
                            </div>
                            <div class="stars mb-3">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                            </div>
                            <p class="card-text lead mb-4">"Perfect for our family vacation! The kids loved the pool and the
                                family
                                suite was spacious and comfortable. We'll definitely be back!"</p>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-success text-white me-3">

                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">David Wilson</h6>
                                    <small class="text-muted">Family Vacation</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card card h-100 border-0 shadow-lg hover-lift">
                        <div class="card-body p-4">
                            <div class="quote-icon mb-3">
                                <i class="fas fa-quote-left fa-2x text-info opacity-25"></i>
                            </div>
                            <div class="stars mb-3">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor
                            </div>
                            <p class="card-text lead mb-4">"The presidential suite was beyond expectations. Every detail was
                                perfect,
                                from the breathtaking view to the personalized butler service."</p>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-info text-white me-3">

                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">James Thompson</h6>
                                    <small class="text-muted">Honeymoon</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Counter Animation
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;

            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const increment = target / speed;

                let currentCount = 0;
                const timer = setInterval(() => {
                    currentCount += increment;
                    if (currentCount < target) {
                        counter.textContent = Math.ceil(currentCount);
                    } else {
                        counter.textContent = target;
                        clearInterval(timer);
                    }
                }, 1);
            });
        }

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;

                    if (element.classList.contains('stats-section')) {
                        animateCounters();
                        observer.unobserve(element);
                    }

                    // Add animation classes
                    if (element.classList.contains('animate-on-scroll')) {
                        element.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                }
            });
        }, observerOptions);

        // Observe elements
        document.addEventListener('DOMContentLoaded', function () {
            // Observe stats section
            const statsSection = document.querySelector('.stats-section');
            if (statsSection) {
                observer.observe(statsSection);
            }

            // Add smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading animation to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Hero Section */
        .hero-section {
            background-size: cover;
            background-position: center;
            padding: 120px 0 100px;
            margin-top: -76px;
            min-height: 60vh;
            display: flex;
            align-items: center;
        }

        .hero-decoration {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .shape-1 {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 40px;
            height: 40px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .shape-3 {
            width: 80px;
            height: 80px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Story Section */
        .story-timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -40px;
            top: 5px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 3px #e9ecef;
        }

        .story-image-container {
            position: relative;
        }

        .main-image {
            transition: transform 0.3s ease;
        }

        .main-image:hover {
            transform: scale(1.02);
        }

        .floating-card {
            bottom: 20px;
            right: 20px;
            min-width: 150px;
            animation: pulse 3s infinite;
        }

        .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mission & Vision Cards */
        .mission-vision-section .card {
            transition: all 0.3s ease;
            border: none;
            overflow: hidden;
        }

        .mission-vision-section .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .card-bg-pattern {
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 255, 255, 0.1) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(255, 255, 255, 0.1) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(255, 255, 255, 0.1) 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        }

        .icon-wrapper .icon-circle {
            width: 80px;
            height: 80px;
            margin: 0 auto;
        }

        .card-accent-line {
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #007bff, #28a745);
            margin: 20px auto 0;
            border-radius: 2px;
        }

        /* Values Section */
        .values-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .value-card {
            transition: all 0.3s ease;
            border-radius: 15px;
        }

        .value-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .icon-bg {
            width: 80px;
            height: 80px;
            transition: transform 0.3s ease;
        }

        .value-card:hover .icon-bg {
            transform: scale(1.1);
        }

        /* Statistics Section */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        .stat-item {
            padding: 30px 20px;
        }

        .stat-number {
            font-size: 3rem;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Testimonials */
        .testimonial-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .testimonial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #007bff, #28a745, #17a2b8);
        }

        .avatar-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content-center: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* Hover Effects */
        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Section Titles */
        .section-title {
            text-align: center;
        }

        .section-title .badge {
            font-size: 0.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0 60px;
                text-align: center;
            }

            .display-5 {
                font-size: 2.5rem;
            }

            .display-4 {
                font-size: 2rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .story-timeline {
                padding-left: 20px;
            }

            .timeline-marker {
                left: -30px;
            }
        }

        /* Animation Classes */
        .animate__animated {
            animation-duration: 1s;
            animation-fill-mode: both;
        }

        .animate__fadeInUp {
            animation-name: fadeInUp;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 30px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
    </style>
@endpush