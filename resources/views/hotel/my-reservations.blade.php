@extends('layouts.hotel')

@section('title', 'My Reservations - Grand Hotel Jakarta')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">My Reservations</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header py-4 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-6 fw-bold mb-2">My Reservations</h1>
                    <p class="mb-0">Manage your hotel bookings and upcoming stays</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('rooms') }}" class="btn btn-light">
                        <i class="fas fa-plus me-2"></i>Book New Room
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Reservations Content -->
    <section class="reservations-section py-5">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($reservations->count() > 0)
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <div class="stat-icon bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                    <i class="fas fa-calendar-check fa-2x text-primary"></i>
                                </div>
                                <h4 class="mb-1">{{ $reservations->where('status', 'confirmed')->count() }}</h4>
                                <small class="text-muted">Confirmed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <div class="stat-icon bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                                <h4 class="mb-1">{{ $reservations->where('status', 'pending')->count() }}</h4>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <div class="stat-icon bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                    <i class="fas fa-check fa-2x text-success"></i>
                                </div>
                                <h4 class="mb-1">{{ $reservations->where('status', 'completed')->count() }}</h4>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card card border-0 shadow-sm text-center">
                            <div class="card-body">
                                <div class="stat-icon bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                    <i class="fas fa-times fa-2x text-danger"></i>
                                </div>
                                <h4 class="mb-1">{{ $reservations->where('status', 'cancelled')->count() }}</h4>
                                <small class="text-muted">Cancelled</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reservations List -->
                <div class="reservations-list">
                    @foreach($reservations as $reservation)
                        <div class="reservation-card card border-0 shadow-sm mb-4 hover-lift">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <!-- Reservation Info -->
                                    <div class="col-lg-6">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="reservation-icon me-3">
                                                <i class="fas fa-hotel fa-2x text-primary"></i>
                                            </div>
                                            <div>
                                                <h5 class="card-title mb-1">{{ $reservation->room->room_type }}</h5>
                                                <p class="text-muted mb-2">Room #{{ $reservation->room->room_number }} • {{ $reservation->number_of_guests }} guest{{ $reservation->number_of_guests > 1 ? 's' : '' }}</p>
                                                <div class="reservation-code">
                                                    <small class="text-muted">Reservation Code:</small>
                                                    <span class="badge bg-light text-dark ms-2">{{ $reservation->reservation_code }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dates & Status -->
                                    <div class="col-lg-3">
                                        <div class="date-info mb-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-calendar-check text-success me-2"></i>
                                                <small class="fw-bold">Check-in</small>
                                            </div>
                                            <div class="date-display">
                                                {{ $reservation->check_in->format('M d, Y') }}
                                                <small class="text-muted d-block">3:00 PM</small>
                                            </div>
                                        </div>
                                        <div class="date-info">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-calendar-times text-danger me-2"></i>
                                                <small class="fw-bold">Check-out</small>
                                            </div>
                                            <div class="date-display">
                                                {{ $reservation->check_out->format('M d, Y') }}
                                                <small class="text-muted d-block">12:00 PM</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Price & Status -->
                                    <div class="col-lg-3">
                                        <div class="price-info mb-3">
                                            <div class="h5 text-primary mb-1">IDR {{ number_format($reservation->total_price, 0, ',', '.') }}</div>
                                            <small class="text-muted">{{ $reservation->check_in->diffInDays($reservation->check_out) }} nights</small>
                                        </div>
                                        <div class="status-info">
                                            @if($reservation->status === 'confirmed')
                                                <span class="badge bg-success px-3 py-2">
                                                    <i class="fas fa-check me-1"></i>Confirmed
                                                </span>
                                            @elseif($reservation->status === 'pending')
                                                <span class="badge bg-warning px-3 py-2">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($reservation->status === 'completed')
                                                <span class="badge bg-secondary px-3 py-2">
                                                    <i class="fas fa-check-circle me-1"></i>Completed
                                                </span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2">
                                                    <i class="fas fa-times me-1"></i>Cancelled
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="action-buttons d-flex justify-content-between align-items-center">
                                            <div class="reservation-details">
                                                @if($reservation->special_requests)
                                                    <small class="text-muted">
                                                        <i class="fas fa-sticky-note me-1"></i>
                                                        Special requests noted
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="btn-group">
                                                <a href="{{ route('reservation.confirmation', $reservation->id) }}"
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </a>
                                                @if($reservation->status === 'confirmed' && $reservation->check_in->isFuture())
                                                    <button class="btn btn-outline-danger btn-sm" onclick="cancelReservation({{ $reservation->id }})">
                                                        <i class="fas fa-times me-1"></i>Cancel
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $reservations->links() }}
                </div>
            @else
                <!-- No Reservations -->
                <div class="no-reservations text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-calendar-times fa-5x text-muted mb-4"></i>
                        <h3 class="text-muted mb-3">No Reservations Found</h3>
                        <p class="text-muted mb-4">You haven't made any reservations yet. Start planning your stay with us!</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('rooms') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Find Rooms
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

    <!-- Help Section -->
    <section class="help-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h3 class="mb-4">Need Help with Your Reservation?</h3>
                    <p class="text-muted mb-4">Our concierge team is available 24/7 to assist with any questions or changes to your booking.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="help-card card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-phone fa-2x text-primary mb-3"></i>
                                    <h6>Call Us</h6>
                                    <p class="small text-muted mb-2">Immediate assistance</p>
                                    <a href="tel:+622112345678" class="btn btn-sm btn-outline-primary">+62 21 1234 5678</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="help-card card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fab fa-whatsapp fa-2x text-success mb-3"></i>
                                    <h6>WhatsApp</h6>
                                    <p class="small text-muted mb-2">Quick responses</p>
                                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sm btn-outline-success">Send Message</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="help-card card border-0 shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-envelope fa-2x text-info mb-3"></i>
                                    <h6>Email</h6>
                                    <p class="small text-muted mb-2">Detailed inquiries</p>
                                    <a href="mailto:reservations@grandhoteljakarta.com" class="btn btn-sm btn-outline-info">Send Email</a>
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
    .stat-card {
        border-radius: 15px;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .reservation-card {
        border-radius: 15px;
        transition: all 0.3s ease;
        border-left: 4px solid #007bff;
    }

    .reservation-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .reservation-icon {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .date-info {
        padding: 10px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .price-info .h5 {
        color: #28a745 !important;
        font-weight: bold;
    }

    .hover-lift {
        transition: all 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .help-card {
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .help-card:hover {
        transform: translateY(-3px);
    }

    .empty-state {
        max-width: 500px;
        margin: 0 auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header .row {
            text-align: center;
        }

        .page-header .col-md-6.text-end {
            margin-top: 20px;
        }

        .reservation-card .row > div {
            margin-bottom: 20px;
        }

        .action-buttons .btn-group {
            width: 100%;
        }

        .action-buttons .btn {
            flex: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to reservation cards
        const cards = document.querySelectorAll('.reservation-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });

        // Cancel reservation function
        window.cancelReservation = function(reservationId) {
            if (confirm('Are you sure you want to cancel this reservation? This action cannot be undone.')) {
                // Here you would typically send an AJAX request to cancel the reservation
                alert('Cancellation request submitted. Our team will contact you shortly.');
            }
        };
    });
</script>
@endpush