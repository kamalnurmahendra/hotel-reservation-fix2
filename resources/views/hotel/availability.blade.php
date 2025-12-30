@extends('layouts.hotel')

@section('title', 'Available Rooms - Book Your Stay')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('rooms') }}">Rooms</a></li>
                <li class="breadcrumb-item active">Check Availability</li>
            </ol>
        </div>
    </nav>

    <!-- Search Summary -->
    <section class="search-summary bg-primary text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2">Available Rooms</h2>
                    <div class="search-details d-flex flex-wrap gap-4">
                        <div class="detail-item">
                            <i class="fas fa-calendar-check me-2"></i>
                            <strong>Check-in:</strong> {{ \Carbon\Carbon::parse(request('check_in'))->format('M d, Y') }}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-times me-2"></i>
                            <strong>Check-out:</strong> {{ \Carbon\Carbon::parse(request('check_out'))->format('M d, Y') }}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users me-2"></i>
                            <strong>Guests:</strong> {{ request('guests') }}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Nights:</strong>
                            {{ \Carbon\Carbon::parse(request('check_in'))->diffInDays(\Carbon\Carbon::parse(request('check_out'))) }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('rooms') }}" class="btn btn-outline-light">
                        <i class="fas fa-search me-2"></i>Modify Search
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Available Rooms -->
    <section class="available-rooms py-5">
        <div class="container">
            @if($availableRooms->count() > 0)
                <div class="section-title text-center mb-5">
                    <h3 class="display-6 fw-bold mb-3">{{ $availableRooms->count() }}
                        Room{{ $availableRooms->count() > 1 ? 's' : '' }} Available</h3>
                    <p class="text-muted lead">Choose your perfect room for your stay</p>
                </div>

                <div class="row g-4">
                    @foreach($availableRooms as $room)
                        <div class="col-lg-6 col-xl-4">
                            <div class="room-card card h-100 border-0 shadow-sm hover-lift">
                                <!-- Room Image -->
                                <div class="card-img-wrapper position-relative overflow-hidden">
                                    @if($room->images && count($room->images) > 0)
                                        <img src="{{ asset($room->images[0]) }}" alt="{{ $room->room_type }}"
                                            class="card-img-top room-image">
                                    @else
                                        <img src="{{ asset('assets/img/standard.jpg') }}" alt="{{ $room->room_type }}"
                                            class="card-img-top room-image">
                                    @endif
                                    <div class="card-img-overlay d-flex align-items-end">
                                        <div class="room-badge">
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>Available
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Room Details -->
                                <div class="card-body d-flex flex-column">
                                    <div class="room-header mb-3">
                                        <h5 class="card-title fw-bold mb-1">{{ $room->room_type }}</h5>
                                        <p class="text-muted small mb-2">{{ $room->room_number }}</p>
                                        <div class="room-rating mb-2">
                                            @for($i = 0; $i < 5; $i++)
                                                <i class="fas fa-star text-warning"></i>
                                            @endfor
                                            <span class="text-muted ms-2">(4.8)</span>
                                        </div>
                                    </div>

                                    <div class="room-features mb-3">
                                        <div class="feature-item mb-2">
                                            <i class="fas fa-users text-primary me-2"></i>
                                            <span>Up to {{ $room->capacity }} guests</span>
                                        </div>
                                        <div class="feature-item mb-2">
                                            <i class="fas fa-bed text-primary me-2"></i>
                                            <span>{{ $room->room_type }}</span>
                                        </div>
                                        @if($room->amenities && count($room->amenities) > 0)
                                            <div class="feature-item">
                                                <i class="fas fa-concierge-bell text-primary me-2"></i>
                                                <span>{{ count($room->amenities) }} amenities</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="room-price mt-auto">
                                        <div class="price-display mb-3">
                                            <span class="currency">IDR</span>
                                            <span class="amount">{{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                            <span class="period">/night</span>
                                        </div>
                                        <div class="total-price text-muted small mb-3">
                                            Total: IDR
                                            {{ number_format($room->price_per_night * \Carbon\Carbon::parse(request('check_in'))->diffInDays(\Carbon\Carbon::parse(request('check_out'))), 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <!-- Booking Button -->
                                    <div class="room-actions">
                                        @auth
                                            <form action="{{ route('reservation.create', $room->id) }}" method="GET" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="check_in" value="{{ request('check_in') }}">
                                                <input type="hidden" name="check_out" value="{{ request('check_out') }}">
                                                <input type="hidden" name="guests" value="{{ request('guests') }}">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-calendar-check me-2"></i>Book Now
                                                </button>
                                            </form>
                                        @else
                                            <div class="login-required">
                                                <p class="text-muted small mb-2">Please login to book this room</p>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('login') }}?redirect={{ url()->current() }}"
                                                        class="btn btn-primary flex-fill">
                                                        <i class="fas fa-sign-in-alt me-1"></i>Login
                                                    </a>
                                                    <a href="{{ route('register') }}?redirect={{ url()->current() }}"
                                                        class="btn btn-outline-primary flex-fill">
                                                        <i class="fas fa-user-plus me-1"></i>Register
                                                    </a>
                                                </div>
                                            </div>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Booking Info -->
                <div class="booking-info mt-5">
                    <div class="card border-info">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="card-title text-info mb-2">
                                        <i class="fas fa-info-circle me-2"></i>Booking Information
                                    </h5>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Free cancellation up to
                                            24 hours before check-in</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Payment required upon
                                            check-in</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>24/7 customer support
                                            available</li>
                                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Instant confirmation
                                            after booking</li>
                                    </ul>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="support-contact">
                                        <i class="fas fa-headset fa-3x text-info mb-3"></i>
                                        <h6>Need Help?</h6>
                                        <p class="mb-2">Call our reservation team</p>
                                        <a href="tel:+622112345678" class="btn btn-info">
                                            <i class="fas fa-phone me-1"></i>+62 21 1234 5678
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- No Rooms Available -->
                <div class="no-rooms text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-calendar-times fa-5x text-muted mb-4"></i>
                        <h3 class="text-muted mb-3">No Rooms Available</h3>
                        <p class="text-muted mb-4">Unfortunately, no rooms are available for your selected dates. Try different
                            dates or contact us for alternatives.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('rooms') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Try Different Dates
                            </a>
                            <a href="{{ route('contact') }}" class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-us bg-light py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h3 class="display-6 fw-bold mb-3">Why Choose Grand Hotel Jakarta?</h3>
                <p class="text-muted lead">Experience luxury and comfort in the heart of Jakarta</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-map-marker-alt fa-3x text-primary"></i>
                        </div>
                        <h5>Prime Location</h5>
                        <p class="text-muted">Located in Jakarta's business district, close to shopping, dining, and
                            attractions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-concierge-bell fa-3x text-success"></i>
                        </div>
                        <h5>24/7 Service</h5>
                        <p class="text-muted">Round-the-clock concierge and room service to ensure your comfort at all
                            times.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt fa-3x text-info"></i>
                        </div>
                        <h5>Safe & Secure</h5>
                        <p class="text-muted">Advanced security systems and hygiene protocols for your peace of mind.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .search-summary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        .detail-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }

        .room-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .room-image {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .room-card:hover .room-image {
            transform: scale(1.05);
        }

        .room-badge {
            padding: 15px;
        }

        .room-rating .fa-star {
            font-size: 0.8rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .price-display {
            text-align: center;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .price-display .currency {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .price-display .amount {
            font-size: 2rem;
            font-weight: bold;
            margin: 0 5px;
        }

        .price-display .period {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .login-required {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            text-align: center;
        }

        .login-required .btn {
            margin: 0 5px;
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .empty-state {
            max-width: 600px;
            margin: 0 auto;
        }

        .feature-card {
            padding: 30px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .search-details {
                flex-direction: column;
                gap: 10px !important;
            }

            .detail-item {
                justify-content: center;
            }

            .price-display .amount {
                font-size: 1.5rem;
            }

            .login-required .d-flex {
                flex-direction: column;
            }

            .login-required .btn {
                margin: 5px 0;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add loading animation to room cards
            const roomCards = document.querySelectorAll('.room-card');
            roomCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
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

            // Add click tracking for booking buttons
            const bookingButtons = document.querySelectorAll('.room-actions .btn');
            bookingButtons.forEach(button => {
                button.addEventListener('click', function () {
                    // Add loading state
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                    this.disabled = true;
                });
            });
        });
    </script>
@endpush