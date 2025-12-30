@extends('layouts.hotel')

@section('title', 'Book Your Room - ' . $room->room_type)

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('rooms') }}">Rooms</a></li>
                <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Available Rooms</a></li>
                <li class="breadcrumb-item active">Book Room</li>
            </ol>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="booking-form-container">
                    <div class="section-title mb-4">
                        <h2 class="display-6 fw-bold mb-3">Complete Your Booking</h2>
                        <p class="text-muted">Please fill in your details to confirm your reservation</p>
                    </div>

                    <div class="booking-card card border-0 shadow-lg">
                        <div class="card-body p-4 p-lg-5">
                            <form action="{{ route('reservation.store') }}" method="POST" id="bookingForm">
                                @csrf
                                <input type="hidden" name="room_id" value="{{ $room->id }}">

                                <!-- Room Information -->
                                <div class="room-info-card mb-4">
                                    <div class="card border-primary">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h5 class="card-title text-primary mb-2">{{ $room->room_type }}</h5>
                                                    <p class="card-text mb-2">Room #{{ $room->room_number }}</p>
                                                    <div class="room-features">
                                                        <span class="badge bg-light text-dark me-2">
                                                            <i class="fas fa-users me-1"></i>{{ $room->capacity }} guests
                                                        </span>
                                                        @if($room->amenities && count($room->amenities) > 0)
                                                            <span class="badge bg-light text-dark">
                                                                <i
                                                                    class="fas fa-concierge-bell me-1"></i>{{ count($room->amenities) }}
                                                                amenities
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <div class="price-info">
                                                        <div class="h4 text-primary mb-0">IDR
                                                            {{ number_format($room->price_per_night, 0, ',', '.') }}
                                                        </div>
                                                        <small class="text-muted">per night</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Guest Information -->
                                <div class="form-section mb-4">
                                    <h5 class="section-title mb-3">
                                        <i class="fas fa-user-circle text-primary me-2"></i>Guest Information
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text"
                                                    class="form-control @error('guest_name') is-invalid @enderror"
                                                    name="guest_name" id="guest_name" placeholder="Full Name"
                                                    value="{{ old('guest_name', auth()->user()?->name ?? '') }}" required>
                                                <label for="guest_name">Full Name *</label>
                                                @error('guest_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="email"
                                                    class="form-control @error('guest_email') is-invalid @enderror"
                                                    name="guest_email" id="guest_email" placeholder="Email Address"
                                                    value="{{ old('guest_email', auth()->user()?->email ?? '') }}" required>
                                                <label for="guest_email">Email Address *</label>
                                                @error('guest_email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="tel"
                                                    class="form-control @error('guest_phone') is-invalid @enderror"
                                                    name="guest_phone" id="guest_phone" placeholder="Phone Number"
                                                    value="{{ old('guest_phone') }}" required>
                                                <label for="guest_phone">Phone Number *</label>
                                                @error('guest_phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select @error('guests') is-invalid @enderror"
                                                    name="guests" id="guests" required>
                                                    <option value="">Select guests</option>
                                                    @for($i = 1; $i <= $room->capacity; $i++)
                                                        <option value="{{ $i }}" {{ old('guests', request('guests')) == $i ? 'selected' : '' }}>
                                                            {{ $i }} Guest{{ $i > 1 ? 's' : '' }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                <label for="guests">Number of Guests *</label>
                                                @error('guests')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stay Dates -->
                                <div class="form-section mb-4">
                                    <h5 class="section-title mb-3">
                                        <i class="fas fa-calendar-alt text-primary me-2"></i>Stay Dates
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="date"
                                                    class="form-control @error('check_in') is-invalid @enderror"
                                                    name="check_in" id="check_in" required
                                                    value="{{ old('check_in', request('check_in')) }}"
                                                    min="{{ date('Y-m-d') }}">
                                                <label for="check_in">Check-in Date *</label>
                                                @error('check_in')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="date"
                                                    class="form-control @error('check_out') is-invalid @enderror"
                                                    name="check_out" id="check_out" required
                                                    value="{{ old('check_out', request('check_out')) }}"
                                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                                <label for="check_out">Check-out Date *</label>
                                                @error('check_out')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Special Requests -->
                                <div class="form-section mb-4">
                                    <h5 class="section-title mb-3">
                                        <i class="fas fa-star text-primary me-2"></i>Special Requests (Optional)
                                    </h5>
                                    <div class="form-floating">
                                        <textarea class="form-control @error('special_requests') is-invalid @enderror"
                                            name="special_requests" id="special_requests"
                                            placeholder="Any special requests or requirements..."
                                            style="height: 100px;">{{ old('special_requests') }}</textarea>
                                        <label for="special_requests">Special Requests</label>
                                        @error('special_requests')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Terms and Conditions -->
                                <div class="form-section mb-4">
                                    <div class="terms-card bg-light p-3 rounded">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" required id="terms">
                                            <label class="form-check-label" for="terms">
                                                I agree to the <a href="#" class="text-primary">terms and conditions</a> and
                                                <a href="#" class="text-primary">cancellation policy</a>.
                                                Payment will be collected upon check-in.
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                        <span class="btn-text">
                                            <i class="fas fa-calendar-check me-2"></i>Confirm Reservation
                                        </span>
                                        <span class="btn-loading d-none">
                                            <i class="fas fa-spinner fa-spin me-2"></i>Processing...
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Booking Summary Sidebar -->
                <div class="col-lg-4">
                    <div class="booking-summary-container sticky-top" style="top: 100px;">
                        <div class="summary-card card border-0 shadow-lg">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-receipt me-2"></i>Booking Summary
                                </h5>
                            </div>
                            <div class="card-body">
                                <!-- Room Preview -->
                                @if($room->images && count($room->images) > 0)
                                    <div class="room-preview mb-4">
                                        <img src="{{ asset($room->images[0]) }}"
                                             alt="{{ $room->room_type }}" class="img-fluid rounded">
                                    </div>
                                @endif
    
                                <!-- Room Details -->
                                <div class="room-details mb-4">
                                    <h6 class="fw-bold mb-3">{{ $room->room_type }}</h6>
                                    <div class="detail-row d-flex justify-content-between mb-2">
                                        <span class="text-muted">Room Number:</span>
                                        <strong>#{{ $room->room_number }}</strong>
                                    </div>
                                    <div class="detail-row d-flex justify-content-between mb-2">
                                        <span class="text-muted">Capacity:</span>
                                        <strong>{{ $room->capacity }} guests</strong>
                                    </div>
                                    <div class="detail-row d-flex justify-content-between mb-2">
                                        <span class="text-muted">Price per night:</span>
                                        <strong>IDR {{ number_format($room->price_per_night, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
    
                                <hr>
    
                                <!-- Price Breakdown -->
                                <div class="price-breakdown mb-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Check-in:</span>
                                        <strong id="checkInDate">-</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Check-out:</span>
                                        <strong id="checkOutDate">-</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Nights:</span>
                                        <strong id="nightsCount">0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span>Guests:</span>
                                        <strong id="guestsCount">-</strong>
                                    </div>
                                </div>
    
                                <hr>
    
                                <!-- Total Price -->
                                <div class="total-price-card bg-success bg-opacity-10 border border-success rounded p-3 text-center mb-4">
                                    <h6 class="text-success mb-2">Total Estimated Cost</h6>
                                    <div class="h3 text-success mb-1" id="totalPrice">IDR 0</div>
                                    <small class="text-muted">Payment due upon check-in</small>
                                </div>
    
                                <!-- Important Notes -->
                                <div class="important-notes">
                                    <h6 class="fw-bold mb-2">Important Notes:</h6>
                                    <ul class="list-unstyled small text-muted">
                                        <li class="mb-1"><i class="fas fa-check text-success me-1"></i>Free cancellation 24h before</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-1"></i>Payment at check-in</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-1"></i>24/7 support available</li>
                                        <li class="mb-0"><i class="fas fa-check text-success me-1"></i>Instant confirmation</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
    
                        <!-- Support Card -->
                        <div class="support-card card border-0 shadow-sm mt-3">
                            <div class="card-body text-center">
                                <div class="support-icon mb-3">
                                    <i class="fas fa-headset fa-2x text-primary"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Need Help?</h6>
                                <p class="text-muted small mb-3">Our reservation team is here to assist you</p>
                                <div class="d-grid gap-2">
                                    <a href="tel:+622112345678" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-phone me-1"></i>Call Now
                                    </a>
                                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-outline-success btn-sm">
                                        <i class="fab fa-whatsapp me-1"></i>WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('styles')
        <style>
            .booking-form-container {
                max-width: 100%;
            }
    
            .booking-card {
                border-radius: 15px;
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            }
    
            .room-info-card .card {
                border-radius: 10px;
            }
    
            .form-floating > .form-control,
            .form-floating > .form-select {
                border: 2px solid #e9ecef;
                border-radius: 10px;
                transition: all 0.3s ease;
            }
    
            .form-floating > .form-control:focus,
            .form-floating > .form-select:focus {
                border-color: #007bff;
                box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            }
    
            .form-floating > label {
                padding: 1rem 0.75rem;
                color: #6c757d;
            }
    
            .section-title {
                color: #2c3e50;
                border-bottom: 3px solid #007bff;
                padding-bottom: 0.5rem;
            }
    
            .terms-card {
                border-left: 4px solid #007bff;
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
    
            .summary-card {
                border-radius: 15px;
                overflow: hidden;
            }
    
            .room-preview img {
                width: 100%;
                height: 200px;
                object-fit: cover;
            }
    
            .total-price-card {
                border-radius: 10px;
            }
    
            .support-card {
                border-radius: 15px;
            }
    
            .hover-lift {
                transition: all 0.3s ease;
            }
    
            .hover-lift:hover {
                transform: translateY(-5px);
            }
    
            /* Responsive Design */
            @media (max-width: 768px) {
                .booking-summary-container {
                    position: static !important;
                    margin-top: 2rem;
                }
    
                .room-preview img {
                    height: 150px;
                }
            }
    
            /* Loading Animation */
            .btn-loading {
                display: inline-flex;
                align-items: center;
            }
        </style>
        @endpush
    
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const pricePerNight = {{ $room->price_per_night }};
                const submitBtn = document.getElementById('submitBtn');
                const btnText = submitBtn.querySelector('.btn-text');
                const btnLoading = submitBtn.querySelector('.btn-loading');
    
                // Format currency function
                function formatCurrency(amount) {
                    return 'IDR ' + amount.toLocaleString('id-ID');
                }
    
                // Calculate and update booking summary
                function updateBookingSummary() {
                    const checkInInput = document.querySelector('input[name="check_in"]');
                    const checkOutInput = document.querySelector('input[name="check_out"]');
                    const guestsSelect = document.querySelector('select[name="guests"]');
    
                    const checkInDate = checkInInput.value;
                    const checkOutDate = checkOutInput.value;
                    const guests = guestsSelect.value;
    
                    // Update display dates
                    document.getElementById('checkInDate').textContent = checkInDate ?
                        new Date(checkInDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '-';
                    document.getElementById('checkOutDate').textContent = checkOutDate ?
                        new Date(checkOutDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '-';
                    document.getElementById('guestsCount').textContent = guests ? guests + ' guest' + (guests > 1 ? 's' : '') : '-';
    
                    // Calculate nights and total
                    if (checkInDate && checkOutDate) {
                        const checkIn = new Date(checkInDate);
                        const checkOut = new Date(checkOutDate);
    
                        if (checkOut > checkIn) {
                            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                            const total = nights * pricePerNight;
    
                            document.getElementById('nightsCount').textContent = nights;
                            document.getElementById('totalPrice').textContent = formatCurrency(total);
                        }
                    }
                }
    
                // Add event listeners
                document.querySelector('input[name="check_in"]').addEventListener('change', updateBookingSummary);
                document.querySelector('input[name="check_out"]').addEventListener('change', updateBookingSummary);
                document.querySelector('select[name="guests"]').addEventListener('change', updateBookingSummary);
    
                // Initialize summary on page load
                updateBookingSummary();
    
                // Form submission handling
                document.getElementById('bookingForm').addEventListener('submit', function(e) {
                    // Show loading state
                    btnText.classList.add('d-none');
                    btnLoading.classList.remove('d-none');
                    submitBtn.disabled = true;
    
                    // Basic validation (Laravel will handle server-side)
                    const requiredFields = ['guest_name', 'guest_email', 'guest_phone', 'check_in', 'check_out', 'guests'];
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
                    const emailField = this.querySelector('[name="guest_email"]');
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
                const formFields = document.querySelectorAll('input, select, textarea');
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
    
                // Auto-resize textarea
                const textarea = document.querySelector('textarea[name="special_requests"]');
                if (textarea) {
                    textarea.addEventListener('input', function() {
                        this.style.height = 'auto';
                        this.style.height = (this.scrollHeight) + 'px';
                    });
                }
    
                // Phone number formatting
                const phoneInput = document.querySelector('input[name="guest_phone"]');
                if (phoneInput) {
                    phoneInput.addEventListener('input', function(e) {
                        let value = e.target.value.replace(/\D/g, '');
                        if (value.length > 0) {
                            if (value.startsWith('62')) {
                                value = '+' + value;
                            } else if (value.startsWith('0')) {
                                value = '+62' + value.substring(1);
                            } else {
                                value = '+62' + value;
                            }
                        }
                        e.target.value = value;
                    });
                }
            });
        </script>
        @endpush
@endsection