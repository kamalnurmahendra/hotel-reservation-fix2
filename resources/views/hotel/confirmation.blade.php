@extends('layouts.hotel')

@section('title', 'Booking Confirmed - ' . $reservation->reservation_code)

@section('content')
    <!-- Confirmation Header -->
    <section
        class="confirmation-header {{ $reservation->status === 'confirmed' ? 'bg-success' : 'bg-warning' }} text-white py-5">
        <div class="container text-center">
            <div class="success-icon mb-4">
                <i
                    class="fas fa-{{ $reservation->status === 'confirmed' ? 'check-circle' : 'clock' }} fa-4x text-white"></i>
            </div>
            <h1 class="display-5 fw-bold mb-3">
                {{ $reservation->status === 'confirmed' ? 'Booking Confirmed!' : 'Confirm Your Booking' }}</h1>
            <p class="lead fs-4 mb-4">
                {{ $reservation->status === 'confirmed' ? 'Your reservation has been successfully confirmed. We look forward to welcoming you at Grand Hotel Jakarta.' : 'Please review your booking details and confirm your reservation.' }}
            </p>
            <div class="reservation-code bg-white bg-opacity-20 rounded-pill px-4 py-2 d-inline-block">
                <h4 class="mb-0 text-white">Reservation Code: <strong>{{ $reservation->reservation_code }}</strong></h4>
            </div>
        </div>
    </section>

    <!-- Booking Details -->
    <section class="booking-details py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Reservation Summary -->
                    <div class="summary-card card border-0 shadow-lg mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>Reservation Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Guest Information</h6>
                                    <div class="info-item mb-2">
                                        <strong>Name:</strong> {{ $reservation->guest_name }}
                                    </div>
                                    <div class="info-item mb-2">
                                        <strong>Email:</strong> {{ $reservation->guest_email }}
                                    </div>
                                    <div class="info-item mb-2">
                                        <strong>Phone:</strong> {{ $reservation->guest_phone }}
                                    </div>
                                    <div class="info-item mb-0">
                                        <strong>Guests:</strong> {{ $reservation->number_of_guests }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Stay Details</h6>
                                    <div class="info-item mb-2">
                                        <strong>Room:</strong> {{ $reservation->room->room_type }}
                                        #{{ $reservation->room->room_number }}
                                    </div>
                                    <div class="info-item mb-2">
                                        <strong>Check-in:</strong> {{ $reservation->check_in->format('l, F d, Y') }}
                                    </div>
                                    <div class="info-item mb-2">
                                        <strong>Check-out:</strong> {{ $reservation->check_out->format('l, F d, Y') }}
                                    </div>
                                    <div class="info-item mb-0">
                                        <strong>Nights:</strong>
                                        {{ $reservation->check_in->diffInDays($reservation->check_out) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="payment-card card border-0 shadow-lg mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-credit-card me-2"></i>Payment Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h6 class="alert-heading mb-2">
                                    <i class="fas fa-info-circle me-2"></i>Payment Due at Check-in
                                </h6>
                                <p class="mb-0">No payment is required now. You will pay the full amount upon arrival at the
                                    hotel reception.</p>
                            </div>

                            <div class="price-breakdown">
                                <div class="d-flex justify-content-between py-2">
                                    <span>Room rate ({{ $reservation->check_in->diffInDays($reservation->check_out) }}
                                        nights):</span>
                                    <strong>IDR {{ number_format($reservation->total_price, 0, ',', '.') }}</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between py-2 total-row">
                                    <span class="h6 mb-0">Total Amount Due:</span>
                                    <span class="h4 mb-0 text-primary">IDR
                                        {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Important Information -->
                    <div class="info-card card border-0 shadow-lg mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>Important Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">Check-in & Check-out</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-clock text-success me-2"></i>Check-in: 3:00 PM
                                        </li>
                                        <li class="mb-2"><i class="fas fa-clock text-danger me-2"></i>Check-out: 12:00 PM
                                        </li>
                                        <li class="mb-0"><i class="fas fa-id-card text-info me-2"></i>Valid ID required</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-warning mb-3">Policies</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-ban text-danger me-2"></i>No smoking in rooms</li>
                                        <li class="mb-2"><i class="fas fa-paw text-warning me-2"></i>Pet policy applies</li>
                                        <li class="mb-0"><i class="fas fa-wifi text-success me-2"></i>Free WiFi available
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons text-center">
                        <div class="row g-3">
                            @if($reservation->status === 'pending')
                                <div class="col-md-6">
                                    <form action="{{ route('reservation.confirm', $reservation->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg w-100">
                                            <i class="fas fa-check me-2"></i>Confirm Reservation
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('rooms') }}" class="btn btn-outline-secondary btn-lg w-100">
                                        <i class="fas fa-times me-2"></i>Cancel & Book Another
                                    </a>
                                </div>
                            @else
                                <div class="col-md-4">
                                    <a href="{{ route('reservations.my') }}" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-list me-2"></i>My Reservations
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="{{ route('rooms') }}" class="btn btn-outline-primary btn-lg w-100">
                                        <i class="fas fa-bed me-2"></i>Book Another Room
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <button onclick="window.print()" class="btn btn-outline-secondary btn-lg w-100">
                                        <i class="fas fa-print me-2"></i>Print Confirmation
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Support -->
    <section class="contact-support bg-light py-5">
        <div class="container text-center">
            <h3 class="mb-4">Need Assistance?</h3>
            <p class="text-muted mb-4">Our team is here to help with any questions about your reservation</p>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-3">
                    <div class="contact-option">
                        <i class="fas fa-phone fa-2x text-primary mb-2"></i>
                        <h6>Call Us</h6>
                        <p class="mb-1">+62 21 1234 5678</p>
                        <small class="text-muted">24/7 Available</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="contact-option">
                        <i class="fab fa-whatsapp fa-2x text-success mb-2"></i>
                        <h6>WhatsApp</h6>
                        <p class="mb-1">+62 812 3456 7890</p>
                        <small class="text-muted">Quick Response</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="contact-option">
                        <i class="fas fa-envelope fa-2x text-info mb-2"></i>
                        <h6>Email</h6>
                        <p class="mb-1">reservations@grandhoteljakarta.com</p>
                        <small class="text-muted">Within 1 hour</small>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .confirmation-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            min-height: 300px;
            display: flex;
            align-items: center;
        }

        .success-icon {
            animation: bounceIn 1s ease-out;
        }

        .reservation-code {
            animation: pulse 2s infinite;
        }

        .summary-card,
        .payment-card,
        .info-card {
            border-radius: 15px;
            overflow: hidden;
        }

        .price-breakdown .total-row {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .contact-option {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .contact-option:hover {
            transform: translateY(-5px);
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        @media print {

            .contact-support,
            .action-buttons .col-md-4:nth-child(3) {
                display: none !important;
            }

            .confirmation-header {
                background: white !important;
                color: black !important;
            }

            .success-icon {
                color: #28a745 !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add print functionality
            const printBtn = document.querySelector('button[onclick="window.print()"]');
            if (printBtn) {
                printBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    window.print();
                });
            }

            // Add animation to cards
            const cards = document.querySelectorAll('.summary-card, .payment-card, .info-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });

            // Auto-hide success message after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.classList.contains('alert-success')) {
                        alert.style.transition = 'opacity 0.5s ease';
                        alert.style.opacity = '0';
                        setTimeout(() => {
                            alert.remove();
                        }, 500);
                    }
                }, 5000);
            });
        });
    </script>
@endpush