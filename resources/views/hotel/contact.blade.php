@extends('layouts.hotel')

@section('title', 'Contact Us - Luxury Hotel Jakarta')

@section('content')
    <!-- Hero Section -->
    <section class="contact-hero position-relative overflow-hidden"
        style="background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 100%), url('{{ asset('assets/img/banner/hero-bg.jpg') }}');">
        <div class="container position-relative">
            <div class="hero-content text-white text-center py-5">
                <div class="animate__animated animate__fadeInUp">
                    <h1 class="display-4 fw-bold mb-4">Get In Touch</h1>
                    <p class="lead fs-4 mb-4">We're here to make your stay unforgettable. Reach out to us for reservations,
                        inquiries, or special requests.</p>
                    <div class="hero-stats d-flex justify-content-center gap-4 flex-wrap">
                        <div class="stat-item text-center">
                            <div class="h2 mb-1">24/7</div>
                            <small>Support Available</small>
                        </div>
                        <div class="stat-item text-center">
                            <div class="h2 mb-1">
                                < 1hr</div>
                                    <small>Response Time</small>
                            </div>
                            <div class="stat-item text-center">
                                <div class="h2 mb-1">5★</div>
                                <small>Service Rating</small>
                            </div>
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

    <!-- Contact Form & Info Section -->
    <section class="contact-section py-5">
        <div class="container">
            <div class="row g-5 align-items-start">
                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-form-container">
                        <div class="section-title mb-4">
                            <span class="badge bg-primary mb-3 px-3 py-2">Get In Touch</span>
                            <h2 class="display-6 fw-bold mb-4">Send Us a Message</h2>
                            <p class="text-muted lead">Have questions about your stay? Need help with reservations? We're here to help!</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="contact-form-card card border-0 shadow-lg">
                            <div class="card-body p-4 p-lg-5">
                                <form action="{{ route('contact') }}" method="POST" id="contactForm" novalidate>
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                       name="name" id="name" placeholder="Your Name"
                                                       value="{{ old('name') }}" required>
                                                <label for="name">Your Name *</label>
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                       name="email" id="email" placeholder="Email Address"
                                                       value="{{ old('email') }}" required>
                                                <label for="email">Email Address *</label>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                                       name="phone" id="phone" placeholder="Phone Number"
                                                       value="{{ old('phone') }}">
                                                <label for="phone">Phone Number</label>
                                                @error('phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select @error('subject') is-invalid @enderror"
                                                        name="subject" id="subject" required>
                                                    <option value="">Choose a subject</option>
                                                    <option value="Reservation Inquiry" {{ old('subject') == 'Reservation Inquiry' ? 'selected' : '' }}>Reservation Inquiry</option>
                                                    <option value="Room Information" {{ old('subject') == 'Room Information' ? 'selected' : '' }}>Room Information</option>
                                                    <option value="Special Requests" {{ old('subject') == 'Special Requests' ? 'selected' : '' }}>Special Requests</option>
                                                    <option value="Events & Banquets" {{ old('subject') == 'Events & Banquets' ? 'selected' : '' }}>Events & Banquets</option>
                                                    <option value="Feedback" {{ old('subject') == 'Feedback' ? 'selected' : '' }}>Feedback</option>
                                                    <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                                <label for="subject">Subject *</label>
                                                @error('subject')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <textarea class="form-control @error('message') is-invalid @enderror"
                                                          name="message" id="message" placeholder="Your Message"
                                                          style="height: 120px;" required>{{ old('message') }}</textarea>
                                                <label for="message">Your Message *</label>
                                                @error('message')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex gap-3 align-items-center">
                                                <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBtn">
                                                    <span class="btn-text">
                                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                                    </span>
                                                    <span class="btn-loading d-none">
                                                        <i class="fas fa-spinner fa-spin me-2"></i>Sending...
                                                    </span>
                                                </button>
                                                <small class="text-muted">We typically respond within 1 hour</small>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information Sidebar -->
                <div class="col-lg-4">
                    <div class="contact-info-sidebar">
                        <!-- Contact Cards -->
                        <div class="contact-info-card card border-0 shadow-sm mb-4 hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                    <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                                </div>
                                <h5 class="fw-bold mb-3">Our Location</h5>
                                <address class="text-muted mb-0">
                                    Grand Hotel Jakarta<br>
                                    Jl. MH Thamrin No. 1<br>
                                    Jakarta Pusat, DKI Jakarta<br>
                                    Indonesia 10310
                                </address>
                            </div>
                        </div>

                        <div class="contact-info-card card border-0 shadow-sm mb-4 hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                    <i class="fas fa-phone fa-2x text-success"></i>
                                </div>
                                <h5 class="fw-bold mb-3">Contact Info</h5>
                                <div class="contact-details text-muted">
                                    <p class="mb-2"><strong>Phone:</strong><br>+62 21 1234 5678</p>
                                    <p class="mb-2"><strong>Email:</strong><br>info@grandhoteljakarta.com</p>
                                    <p class="mb-0"><strong>WhatsApp:</strong><br>+62 812 3456 7890</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-info-card card border-0 shadow-sm mb-4 hover-lift">
                            <div class="card-body text-center p-4">
                                <div class="icon-wrapper bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                    <i class="fas fa-clock fa-2x text-info"></i>
                                </div>
                                <h5 class="fw-bold mb-3">Business Hours</h5>
                                <div class="hours-list text-muted">
                                    <p class="mb-2"><strong>Front Desk:</strong><br>24/7 Available</p>
                                    <p class="mb-2"><strong>Reservations:</strong><br>8:00 AM - 10:00 PM</p>
                                    <p class="mb-2"><strong>Housekeeping:</strong><br>9:00 AM - 6:00 PM</p>
                                    <p class="mb-0"><strong>Room Service:</strong><br>24/7 Available</p>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="quick-actions">
                            <h6 class="fw-bold mb-3">Quick Actions</h6>
                            <div class="d-grid gap-2">
                                <a href="tel:+622112345678" class="btn btn-outline-primary">
                                    <i class="fas fa-phone me-2"></i>Call Now
                                </a>
                                <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-outline-success">
                                    <i class="fab fa-whatsapp me-2"></i>WhatsApp
                                </a>
                                <a href="{{ route('rooms') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-bed me-2"></i>Book Room
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>

    <!-- Map Section -->
    <section class="map-section bg-light py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <span class="badge bg-primary mb-3 px-3 py-2">Location</span>
                <h2 class="display-6 fw-bold mb-4">Find Us Here</h2>
                <p class="text-muted lead">Located in the heart of Jakarta's business district, easily accessible from all major transport hubs.</p>
            </div>
            <div class="map-container card border-0 shadow-lg overflow-hidden">
                <div class="ratio ratio-16x9">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.498693783767!2d106.816666!3d-6.208763!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e94539f4b9%3A0x4c64b2b4b1b1b1b1!2sJakarta%20Cathedral!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="map-overlay">
                    <div class="d-flex justify-content-between align-items-center p-3">
                        <div>
                            <h6 class="mb-0 fw-bold">Grand Hotel Jakarta</h6>
                            <small class="text-muted">Jl. MH Thamrin No. 1, Jakarta Pusat</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="https://maps.google.com/?q=Jakarta+Cathedral" target="_blank"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-directions me-1"></i>Get Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Methods -->
    <section class="contact-methods py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="display-6 fw-bold mb-4">Multiple Ways to Reach Us</h2>
                <p class="text-muted lead">Choose the contact method that works best for you</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-method-card card h-100 border-0 shadow-sm text-center hover-lift">
                        <div class="card-body p-4">
                            <div class="method-icon mb-4">
                                <div class="icon-bg bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <i class="fas fa-phone fa-3x text-primary"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-3">Phone Support</h5>
                            <p class="text-muted mb-4">Call us for immediate assistance with reservations and inquiries</p>
                            <div class="contact-info mb-3">
                                <p class="h6 text-primary mb-1">+62 21 1234 5678</p>
                                <small class="text-muted">24/7 Available</small>
                            </div>
                            <a href="tel:+622112345678" class="btn btn-outline-primary">
                                <i class="fas fa-phone me-2"></i>Call Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-method-card card h-100 border-0 shadow-sm text-center hover-lift">
                        <div class="card-body p-4">
                            <div class="method-icon mb-4">
                                <div class="icon-bg bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <i class="fab fa-whatsapp fa-3x text-success"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-3">WhatsApp Business</h5>
                            <p class="text-muted mb-4">Quick responses for instant booking confirmations and updates</p>
                            <div class="contact-info mb-3">
                                <p class="h6 text-success mb-1">+62 812 3456 7890</p>
                                <small class="text-muted">Average response: 5 minutes</small>
                            </div>
                            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-outline-success">
                                <i class="fab fa-whatsapp me-2"></i>Send Message
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="contact-method-card card h-100 border-0 shadow-sm text-center hover-lift">
                        <div class="card-body p-4">
                            <div class="method-icon mb-4">
                                <div class="icon-bg bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <i class="fas fa-envelope fa-3x text-info"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-3">Email Support</h5>
                            <p class="text-muted mb-4">Send detailed inquiries and receive comprehensive responses</p>
                            <div class="contact-info mb-3">
                                <p class="h6 text-info mb-1">info@grandhoteljakarta.com</p>
                                <small class="text-muted">Response within 1 hour</small>
                            </div>
                            <a href="mailto:info@grandhoteljakarta.com" class="btn btn-outline-info">
                                <i class="fas fa-envelope me-2"></i>Send Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section bg-light py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="display-6 fw-bold mb-4">Frequently Asked Questions</h2>
                <p class="text-muted lead">Quick answers to common questions about our hotel and services</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What time is check-in and check-out?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Check-in time is 3:00 PM and check-out time is 12:00 PM. Early check-in or late check-out may be available upon request, subject to availability.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Do you offer airport transportation?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we offer airport transportation services. Please contact our concierge at least 24 hours in advance to arrange pickup from Soekarno-Hatta International Airport.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Is breakfast included in the room rate?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, all room rates include a complimentary breakfast buffet served in our restaurant from 6:00 AM to 10:00 AM daily.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Do you accept pets?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We welcome well-behaved pets in designated pet-friendly rooms. A pet fee of IDR 150,000 per stay applies. Please inform us in advance of your pet's arrival.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        /* Hero Section */
        .contact-hero {
            background-size: cover;
            background-position: center;
            padding: 120px 0 100px;
            margin-top: -76px;
            min-height: 50vh;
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
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .hero-stats .stat-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Contact Form */
        .contact-form-card {
            border-radius: 15px;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .form-floating > .form-control,
        .form-floating > .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-floating > .form-control:focus,
        .form-floating > .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            background: white;
        }

        .form-floating > label {
            padding: 1rem 0.75rem;
            color: #6c757d;
        }

        .btn-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 123, 255, 0.3);
        }

        /* Contact Info Cards */
        .contact-info-card {
            border-radius: 15px;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .contact-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
        }

        /* Map Section */
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            position: relative;
        }

        .map-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
        }

        /* Contact Methods */
        .contact-method-card {
            border-radius: 15px;
            transition: all 0.3s ease;
            background: white;
        }

        .contact-method-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .icon-bg {
            width: 100px;
            height: 100px;
            transition: transform 0.3s ease;
        }

        .contact-method-card:hover .icon-bg {
            transform: scale(1.1);
        }

        /* FAQ Section */
        .accordion-button {
            background: white;
            border: none;
            border-radius: 10px !important;
            box-shadow: none;
            font-size: 1.1rem;
        }

        .accordion-button:not(.collapsed) {
            background: #f8f9fa;
            color: #007bff;
        }

        .accordion-item {
            border-radius: 10px;
            overflow: hidden;
        }

        /* Hover Effects */
        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Section Titles */
        .section-title .badge {
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Animations */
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .contact-hero {
                padding: 80px 0 60px;
                text-align: center;
            }

            .hero-stats {
                justify-content: center;
                margin-top: 30px;
            }

            .hero-stats .stat-item {
                margin: 0 10px;
            }

            .display-6 {
                font-size: 2rem;
            }

            .contact-form-card .card-body {
                padding: 2rem 1.5rem;
            }

            .icon-bg {
                width: 80px;
                height: 80px;
            }

            .icon-bg i {
                font-size: 2rem;
            }
        }

        /* Loading Animation */
        .btn-loading {
            display: inline-flex;
            align-items: center;
        }

        /* Success Animation */
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .alert-success {
            animation: successPulse 0.6s ease;
        }
    </style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form handling
        const contactForm = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');

        contactForm.addEventListener('submit', function(e) {
            // Show loading state
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
            submitBtn.disabled = true;

            // Basic validation (Laravel will handle server-side validation)
            const requiredFields = ['name', 'email', 'subject', 'message'];
            let isValid = true;

            requiredFields.forEach(fieldName => {
                const field = this.querySelector(`[name="${fieldName}"]`);
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            // Email validation
            const emailField = this.querySelector('[name="email"]');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailField.value && !emailRegex.test(emailField.value)) {
                emailField.classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                // Reset button state
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
                submitBtn.disabled = false;
            }
            // If valid, form will submit normally
        });

        // Real-time validation feedback
        const formFields = contactForm.querySelectorAll('input, select, textarea');
        formFields.forEach(field => {
            field.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }

                // Email validation
                if (this.type === 'email' && this.value) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(this.value)) {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                }
            });

            field.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // Smooth scrolling for anchor links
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

        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    element.classList.add('animate__animated', 'animate__fadeInUp');
                    observer.unobserve(element);
                }
            });
        }, observerOptions);

        // Observe elements
        const animateElements = document.querySelectorAll('.contact-info-card, .contact-method-card, .section-title');
        animateElements.forEach(element => {
            observer.observe(element);
        });

        // Add loading animation to contact method cards
        const contactCards = document.querySelectorAll('.contact-method-card');
        contactCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 150);
        });

        // Phone number formatting
        const phoneInput = document.querySelector('input[name="phone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                // Remove all non-numeric characters
                let value = e.target.value.replace(/\D/g, '');

                // Format as Indonesian phone number
                if (value.length > 0) {
                    if (value.startsWith('62')) {
                        // Already has country code
                        value = '+' + value;
                    } else if (value.startsWith('0')) {
                        // Local format, convert to international
                        value = '+62' + value.substring(1);
                    } else {
                        // Add country code
                        value = '+62' + value;
                    }
                }

                e.target.value = value;
            });
        }

        // Auto-resize textarea
        const messageTextarea = document.querySelector('textarea[name="message"]');
        if (messageTextarea) {
            messageTextarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }

        // Success message animation
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            successAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Add click tracking for contact methods
        const contactButtons = document.querySelectorAll('.contact-method-card .btn');
        contactButtons.forEach(button => {
            button.addEventListener('click', function() {
                // You could add analytics tracking here
                console.log('Contact method clicked:', this.textContent.trim());
            });
        });
    });
</script>
@endpush