@extends('layouts.hotel')

@section('title', $room->room_type)

@section('content')
    <section class="room-detail-section">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="modern-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('rooms') }}">Rooms</a></li>
                    <li class="breadcrumb-item active">{{ $room->room_type }}</li>
                </ol>
            </nav>

            <!-- Room Header -->
            <div class="room-detail-header">
                <div class="room-title-section">
                    <div class="breadcrumb-wrapper mb-3">
                        <nav aria-label="breadcrumb" class="modern-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">
                                        <i class="fas fa-home"></i> Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('rooms') }}">
                                        <i class="fas fa-bed"></i> Rooms</a></li>
                                <li class="breadcrumb-item active">
                                    <i class="fas fa-door-open"></i> {{ $room->room_type }}
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <h1 class="room-detail-title">
                        <i class="fas fa-bed"></i>
                        {{ $room->room_type }}
                    </h1>

                    <div class="room-meta-info">
                        <div class="meta-item primary">
                            <i class="fas fa-user-friends"></i>
                            <span>{{ $room->capacity }} Guest{{ $room->capacity > 1 ? 's' : '' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-home"></i>
                            <span>{{ ucfirst($room->room_type) }} Room</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-door-open"></i>
                            <span>Room {{ $room->room_number }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="room-status-badge {{ $room->is_available ? 'available' : 'unavailable' }}">
                                <i class="fas {{ $room->is_available ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                {{ $room->is_available ? 'Available' : 'Not Available' }}
                            </span>
                        </div>
                    </div>

                    <div class="room-features-preview mt-3">
                        <div class="feature-tags">
                            @if($room->amenities && count($room->amenities) > 0)
                                @php
                                    $previewAmenities = array_slice($room->amenities, 0, 3);
                                @endphp
                                @foreach($previewAmenities as $amenity)
                                    <span class="feature-tag">
                                        <i class="fas fa-check"></i>
                                        {{ $amenity }}
                                    </span>
                                @endforeach
                                @if(count($room->amenities) > 3)
                                    <span class="feature-tag more">
                                        +{{ count($room->amenities) - 3 }} more
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <div class="room-price-section">
                    <div class="price-display">
                        <div class="price-main">
                            <span class="price-currency">Rp</span>
                            <span class="price-amount">{{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                        </div>
                        <span class="price-period">per night</span>
                        <div class="price-breakdown">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i>
                                Taxes and fees included
                            </small>
                        </div>
                    </div>

                    @if($room->is_available)
                        <div class="quick-action-buttons mt-3">
                            <button class="btn btn-outline-primary btn-sm" onclick="scrollToBooking()">
                                <i class="fas fa-calendar-check"></i>
                                Book Now
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="toggleWishlist()">
                                <i class="far fa-heart"></i>
                                Save
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="row">
                <!-- Room Images & Details -->
                <div class="col-lg-8">
                    <!-- Room Images -->
                    <div class="room-images-section">
                        @if($room->images && count($room->images) > 0)
                            <!-- Main Image -->
                            <div class="room-main-image">
                                <img id="mainRoomImage" src="{{ asset($room->images[0]) }}" class="img-fluid room-detail-image"
                                    alt="{{ $room->room_type }}">
                            </div>

                            <!-- Thumbnails -->
                            @if(count($room->images) > 1)
                                <div class="room-thumbnails">
                                    @foreach($room->images as $image)
                                        <div class="thumbnail-item">
                                            <img src="{{ asset($image) }}" class="room-thumbnail cursor-pointer"
                                                alt="Room Image {{ $loop->iteration }}" onclick="changeMainImage(this.src)">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="room-main-image">
                                <img src="{{ asset('images/default-room.jpg') }}" class="img-fluid room-detail-image"
                                    alt="Default Room">
                            </div>
                        @endif
                    </div>

                    <!-- Room Description -->
                    <div class="room-description-card">
                        <div class="card-header">
                            <h3><i class="fas fa-info-circle"></i> About This Room</h3>
                        </div>
                        <div class="card-body">
                            <p class="room-description">{{ $room->description }}</p>
                        </div>
                    </div>

                    <!-- Amenities -->
                    @if(!empty($room->amenities))
                        <div class="room-amenities-card">
                            <div class="card-header">
                                <h3><i class="fas fa-star"></i> Amenities & Services</h3>
                            </div>
                            <div class="card-body">
                                <div class="amenities-grid">
                                    @php
                                        $amenities = is_array($room->amenities) ? $room->amenities : [];
                                    @endphp

                                    @foreach($amenities as $amenity)
                                        <div class="amenity-item">
                                            <i class="fas fa-check-circle"></i>
                                            <span>{{ $amenity }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Booking Sidebar -->
                <div class="col-lg-4">
                    <div class="booking-sidebar">
                        <div class="booking-card">
                            <div class="booking-header">
                                <h3><i class="fas fa-calendar-check"></i> Book This Room</h3>
                            </div>
                            <div class="booking-body">
                                <div class="booking-price">
                                    <div class="price-main">
                                        <span class="price-amount">Rp
                                            {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                        <span class="price-period">per night</span>
                                    </div>
                                </div>

                                @if($room->is_available)
                                    <form action="{{ route('reservation.create', $room->id) }}" method="GET"
                                        id="quickBookingForm" class="booking-form">
                                        <div class="form-group mb-4">
                                            <label class="form-label" for="check_in">
                                                <i class="fas fa-calendar-check"></i>
                                                Check-in Date
                                            </label>
                                            <div class="input-group">
                                                <input type="date" class="form-control" name="check_in" id="check_in" required
                                                    min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="form-label" for="check_out">
                                                <i class="fas fa-calendar-times"></i>
                                                Check-out Date
                                            </label>
                                            <div class="input-group">
                                                <input type="date" class="form-control" name="check_out" id="check_out" required
                                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                    value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="form-label" for="guests">
                                                <i class="fas fa-user-friends"></i>
                                                Number of Guests
                                            </label>
                                            <div class="input-group">
                                                <select class="form-select" name="guests" id="guests" required>
                                                    @for($i = 1; $i <= $room->capacity; $i++)
                                                        <option value="{{ $i }}" {{ $i == 1 ? 'selected' : '' }}>
                                                            {{ $i }} Guest{{ $i > 1 ? 's' : '' }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                <span class="input-group-text"><i class="fas fa-users"></i></span>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn-book-now w-100" id="bookNowBtn">
                                            <span class="btn-text">
                                                <i class="fas fa-calendar-check"></i>
                                                Book Now
                                            </span>
                                            <span class="btn-loading" style="display: none;">
                                                <i class="fas fa-spinner fa-spin"></i>
                                                Processing...
                                            </span>
                                        </button>
                                    </form>
                                @else
                                    <div class="unavailable-notice">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <p>This room is currently not available for booking.</p>
                                        <button class="btn-book-now disabled" disabled>
                                            <i class="fas fa-ban"></i>
                                            Not Available
                                        </button>
                                    </div>
                                @endif

                                <div class="booking-info">
                                    <h6><i class="fas fa-info-circle"></i> Important Information</h6>
                                    <ul>
                                        <li><i class="fas fa-clock"></i> Check-in: 3:00 PM</li>
                                        <li><i class="fas fa-clock"></i> Check-out: 12:00 PM</li>
                                        <li><i class="fas fa-undo"></i> Free cancellation 48 hours before check-in</li>
                                        <li><i class="fas fa-coffee"></i> Breakfast included for all room types</li>
                                    </ul>
                                </div>

                                <!-- Quick Availability Check -->
                                <div class="availability-check">
                                    <h6><i class="fas fa-search"></i> Check Availability</h6>
                                    <form action="{{ route('availability.check') }}" method="GET" class="availability-form">
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-calendar"></i>
                                                Check-in
                                            </label>
                                            <input type="date" class="form-control" name="check_in" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-calendar"></i>
                                                Check-out
                                            </label>
                                            <input type="date" class="form-control" name="check_out" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">
                                                <i class="fas fa-users"></i>
                                                Guests
                                            </label>
                                            <select class="form-select" name="guests">
                                                @for($i = 1; $i <= $room->capacity; $i++)
                                                    <option value="{{ $i }}">{{ $i }} Guest{{ $i > 1 ? 's' : '' }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <button type="submit" class="btn-check-availability">
                                            <i class="fas fa-search"></i>
                                            Check Availability
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Rooms -->
            @if(isset($relatedRooms) && $relatedRooms->count() > 0)
                <div class="related-rooms-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-bed"></i>
                            Related Rooms
                        </h3>
                        <p class="section-subtitle">You might also like these rooms</p>
                    </div>
                    <div class="related-rooms-grid">
                        @foreach($relatedRooms as $relatedRoom)
                            <div class="room-card" data-room-id="{{ $relatedRoom->id }}">
                                <div class="room-image-container">
                                    <a href="{{ route('room.detail', $relatedRoom->id) }}" class="room-image-link">
                                        @if($relatedRoom->images && count($relatedRoom->images) > 0)
                                            <img src="{{ asset($relatedRoom->images[0]) }}" alt="{{ $relatedRoom->room_type }}"
                                                class="room-image" />
                                        @else
                                            <img src="{{ asset('images/default-room.jpg') }}" alt="Default Room" class="room-image" />
                                        @endif
                                    </a>
                                    <div class="room-badges">
                                        <span class="room-price">
                                            <i class="fas fa-tag"></i>
                                            Rp {{ number_format($relatedRoom->price_per_night, 0, ',', '.') }}
                                        </span>
                                        @if(!$relatedRoom->is_available)
                                            <span class="room-status-badge unavailable">
                                                <i class="fas fa-times-circle"></i>
                                                Not Available
                                            </span>
                                        @else
                                            <span class="room-status-badge available">
                                                <i class="fas fa-check-circle"></i>
                                                Available
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="room-content">
                                    <div class="room-header">
                                        <h3 class="room-title">
                                            <a href="{{ route('room.detail', $relatedRoom->id) }}">{{ $relatedRoom->room_type }}</a>
                                        </h3>
                                        <div class="room-rating">
                                            <div class="stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= 4 ? 'active' : '' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="rating-text">(4.2)</span>
                                        </div>
                                    </div>
                                    <div class="room-details">
                                        <div class="room-detail-item">
                                            <i class="fas fa-user-friends"></i>
                                            <span>{{ $relatedRoom->capacity }}
                                                Guest{{ $relatedRoom->capacity > 1 ? 's' : '' }}</span>
                                        </div>
                                        <div class="room-detail-item">
                                            <i class="fas fa-bed"></i>
                                            <span>{{ ucfirst($relatedRoom->room_type) }} Room</span>
                                        </div>
                                        <div class="room-detail-item">
                                            <i class="fas fa-ruler-combined"></i>
                                            <span>35 m²</span>
                                        </div>
                                    </div>
                                    <div class="room-footer">
                                        <div class="room-actions">
                                            <a href="{{ route('room.detail', $relatedRoom->id) }}"
                                                class="btn-room-action view-details">
                                                <i class="fas fa-eye"></i>
                                                <span>View Details</span>
                                            </a>
                                            @if($relatedRoom->is_available)
                                                <form action="{{ route('reservation.create', $relatedRoom->id) }}" method="GET"
                                                    class="quick-booking-form">
                                                    <input type="hidden" name="check_in" value="{{ date('Y-m-d') }}">
                                                    <input type="hidden" name="check_out"
                                                        value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                                    <input type="hidden" name="guests" value="1">
                                                    <button type="submit" class="btn-room-action book-now">
                                                        <i class="fas fa-calendar-check"></i>
                                                        <span>Book Now</span>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn-room-action not-available" disabled>
                                                    <i class="fas fa-ban"></i>
                                                    <span>Not Available</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>



    @push('scripts')
        <script>
            // Image gallery functionality
            function changeMainImage(src) {
                document.getElementById('mainRoomImage').src = src;
            }

            // Date validation and auto-calculation
            const today = new Date().toISOString().split('T')[0];
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const tomorrowStr = tomorrow.toISOString().split('T')[0];

            // Set minimum dates for all date inputs
            document.querySelectorAll('input[name="check_in"]').forEach(input => {
                input.min = today;
                if (!input.value) {
                    input.value = today;
                }

                input.addEventListener('change', function () {
                    const checkOut = document.querySelector('input[name="check_out"]');
                    if (checkOut) {
                        const nextDay = new Date(this.value);
                        nextDay.setDate(nextDay.getDate() + 1);
                        const nextDayStr = nextDay.toISOString().split('T')[0];
                        checkOut.min = nextDayStr;

                        if (new Date(checkOut.value) <= new Date(this.value)) {
                            checkOut.value = nextDayStr;
                        }

                        // Update availability check dates too
                        const availabilityCheckIn = document.querySelector('#quickBookingForm input[name="check_in"]');
                        if (availabilityCheckIn) {
                            availabilityCheckIn.value = this.value;
                        }
                    }
                    validateDates();
                });

                input.addEventListener('input', validateDates);
            });

            document.querySelectorAll('input[name="check_out"]').forEach(input => {
                input.min = tomorrowStr;
                if (!input.value) {
                    input.value = tomorrowStr;
                }
                input.addEventListener('change', validateDates);
                input.addEventListener('input', validateDates);
            });

            // Date validation function
            function validateDates() {
                const checkIn = document.querySelector('#quickBookingForm input[name="check_in"]');
                const checkOut = document.querySelector('#quickBookingForm input[name="check_out"]');
                const bookBtn = document.getElementById('bookNowBtn');

                if (checkIn && checkOut && bookBtn) {
                    const checkInDate = new Date(checkIn.value);
                    const checkOutDate = new Date(checkOut.value);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    // Remove previous validation classes
                    checkIn.classList.remove('is-valid', 'is-invalid');
                    checkOut.classList.remove('is-valid', 'is-invalid');

                    let isValid = true;
                    let message = '';

                    // Check if dates are provided
                    if (!checkIn.value || !checkOut.value) {
                        isValid = false;
                        message = 'Please select both check-in and check-out dates';
                    }
                    // Check if check-in is in the past
                    else if (checkInDate < today) {
                        isValid = false;
                        checkIn.classList.add('is-invalid');
                        message = 'Check-in date cannot be in the past';
                    }
                    // Check if check-out is before check-in
                    else if (checkOutDate <= checkInDate) {
                        isValid = false;
                        checkOut.classList.add('is-invalid');
                        checkIn.classList.add('is-invalid');
                        message = 'Check-out date must be after check-in date';
                    }
                    // Valid dates
                    else {
                        checkIn.classList.add('is-valid');
                        checkOut.classList.add('is-valid');
                    }

                    // Update button state
                    if (isValid) {
                        bookBtn.disabled = false;
                        bookBtn.classList.remove('disabled');
                    } else {
                        bookBtn.disabled = true;
                        bookBtn.classList.add('disabled');
                    }
                }
            }

            // Enhanced form submission with loading state
            const quickBookingForm = document.getElementById('quickBookingForm');
            if (quickBookingForm) {
                quickBookingForm.addEventListener('submit', function (e) {
                    const checkIn = this.querySelector('input[name="check_in"]').value;
                    const checkOut = this.querySelector('input[name="check_out"]').value;
                    const guests = this.querySelector('select[name="guests"]').value;
                    const bookBtn = document.getElementById('bookNowBtn');
                    const btnText = bookBtn.querySelector('.btn-text');
                    const btnLoading = bookBtn.querySelector('.btn-loading');

                    // Client-side validation
                    if (!checkIn || !checkOut || !guests) {
                        e.preventDefault();
                        showNotification('Please fill in all required booking details.', 'error');
                        return false;
                    }

                    if (new Date(checkOut) <= new Date(checkIn)) {
                        e.preventDefault();
                        showNotification('Check-out date must be after check-in date.', 'error');
                        return false;
                    }

                    // Show loading state
                    e.preventDefault(); // Prevent immediate submission

                    // Add loading state
                    bookBtn.classList.add('loading');
                    btnText.style.display = 'none';
                    btnLoading.style.display = 'inline-flex';
                    bookBtn.disabled = true;

                    // Simulate form processing (remove this in production)
                    setTimeout(() => {
                        // Show success message
                        showNotification('Redirecting to booking page...', 'success');

                        // Submit the form after a short delay
                        setTimeout(() => {
                            this.submit();
                        }, 1000);
                    }, 800);

                    return false;
                });
            }

            // Availability check functionality
            const availabilityForm = document.querySelector('.availability-form');
            if (availabilityForm) {
                availabilityForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const checkIn = this.querySelector('input[name="check_in"]').value;
                    const checkOut = this.querySelector('input[name="check_out"]').value;
                    const guests = this.querySelector('select[name="guests"]').value;
                    const submitBtn = this.querySelector('.btn-check-availability');

                    if (!checkIn || !checkOut) {
                        showNotification('Please select both check-in and check-out dates.', 'error');
                        return;
                    }

                    // Add loading state
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
                    submitBtn.disabled = true;

                    // Simulate availability check (replace with actual API call)
                    setTimeout(() => {
                        showNotification('Room is available for the selected dates!', 'success');
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 1500);
                });
            }

            // Notification system
            function showNotification(message, type = 'info') {
                // Remove existing notifications
                const existingNotifications = document.querySelectorAll('.notification');
                existingNotifications.forEach(notif => notif.remove());

                // Create notification element
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                            <div class="notification-content">
                                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
                                <span>${message}</span>
                                <button class="notification-close" onclick="this.parentElement.parentElement.remove()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `;

                // Add styles
                notification.style.cssText = `
                            position: fixed;
                            top: 20px;
                            right: 20px;
                            z-index: 10000;
                            background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
                            color: white;
                            padding: 1rem 1.5rem;
                            border-radius: 12px;
                            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                            transform: translateX(100%);
                            transition: transform 0.3s ease;
                            max-width: 400px;
                            animation: slideInRight 0.3s ease forwards;
                        `;

                document.body.appendChild(notification);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.style.transform = 'translateX(100%)';
                        setTimeout(() => notification.remove(), 300);
                    }
                }, 5000);
            }

            // Add CSS for notifications
            const notificationStyles = document.createElement('style');
            notificationStyles.textContent = `
                        @keyframes slideInRight {
                            to { transform: translateX(0); }
                        }
                        .notification-content {
                            display: flex;
                            align-items: center;
                            gap: 0.75rem;
                        }
                        .notification-close {
                            background: none;
                            border: none;
                            color: white;
                            cursor: pointer;
                            padding: 0.25rem;
                            margin-left: auto;
                            opacity: 0.8;
                            transition: opacity 0.3s ease;
                        }
                        .notification-close:hover {
                            opacity: 1;
                        }
                    `;
            document.head.appendChild(notificationStyles);

            // Guest selector enhancement
            const guestSelect = document.querySelector('#quickBookingForm select[name="guests"]');
            if (guestSelect) {
                guestSelect.addEventListener('change', function () {
                    const selectedValue = this.value;
                    const roomCapacity = {{ $room->capacity }};

                    if (parseInt(selectedValue) > roomCapacity) {
                        showNotification(`This room can accommodate maximum ${roomCapacity} guest(s).`, 'error');
                        this.value = roomCapacity;
                    }
                });
            }

            // Initialize form validation on page load
            document.addEventListener('DOMContentLoaded', function () {
                validateDates();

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
            });

            // Scroll to booking form function
            function scrollToBooking() {
                const bookingSection = document.querySelector('.booking-sidebar');
                if (bookingSection) {
                    bookingSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    // Highlight the booking form temporarily
                    const bookingCard = document.querySelector('.booking-card');
                    if (bookingCard) {
                        bookingCard.style.boxShadow = '0 0 20px rgba(54, 211, 217, 0.5)';
                        bookingCard.style.transform = 'scale(1.02)';

                        setTimeout(() => {
                            bookingCard.style.boxShadow = '';
                            bookingCard.style.transform = '';
                        }, 2000);
                    }
                }
            }

            // Toggle wishlist function
            function toggleWishlist() {
                const wishlistBtn = document.querySelector('.quick-action-buttons .btn-outline-secondary');
                const icon = wishlistBtn.querySelector('i');

                if (icon.classList.contains('far')) {
                    // Add to wishlist
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    wishlistBtn.classList.remove('btn-outline-secondary');
                    wishlistBtn.classList.add('btn-outline-danger');
                    wishlistBtn.innerHTML = '<i class="fas fa-heart"></i> Saved';
                    showNotification('Room added to your favorites!', 'success');

                    // Store in localStorage
                    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
                    if (!wishlist.includes({{ $room->id }})) {
                        wishlist.push({{ $room->id }});
                        localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    }
                } else {
                    // Remove from wishlist
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    wishlistBtn.classList.remove('btn-outline-danger');
                    wishlistBtn.classList.add('btn-outline-secondary');
                    wishlistBtn.innerHTML = '<i class="far fa-heart"></i> Save';
                    showNotification('Room removed from favorites!', 'info');

                    // Remove from localStorage
                    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
                    const index = wishlist.indexOf({{ $room->id }});
                    if (index > -1) {
                        wishlist.splice(index, 1);
                        localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    }
                }
            }

            // Check wishlist status on page load
            document.addEventListener('DOMContentLoaded', function () {
                const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
                const wishlistBtn = document.querySelector('.quick-action-buttons .btn-outline-secondary');

                if (wishlist.includes({{ $room->id }}) && wishlistBtn) {
                    const icon = wishlistBtn.querySelector('i');
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    wishlistBtn.classList.remove('btn-outline-secondary');
                    wishlistBtn.classList.add('btn-outline-danger');
                    wishlistBtn.innerHTML = '<i class="fas fa-heart"></i> Saved';
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            /* Enhanced Room Header Styles */
            .breadcrumb-wrapper {
                margin-bottom: 1rem;
            }

            .modern-breadcrumb {
                background: transparent;
                padding: 0;
                margin: 0;
            }

            .modern-breadcrumb .breadcrumb {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .modern-breadcrumb .breadcrumb-item {
                display: flex;
                align-items: center;
                font-size: 14px;
                font-weight: 500;
            }

            .modern-breadcrumb .breadcrumb-item a {
                color: #6b7280;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 0.25rem;
                transition: color 0.3s ease;
                padding: 0.25rem 0.5rem;
                border-radius: 6px;
            }

            .modern-breadcrumb .breadcrumb-item a:hover {
                color: #36d3d9;
                background: rgba(54, 211, 217, 0.1);
            }

            .modern-breadcrumb .breadcrumb-item a i {
                font-size: 12px;
            }

            .modern-breadcrumb .breadcrumb-item.active {
                color: #374151;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 0.25rem;
                padding: 0.25rem 0.5rem;
                background: rgba(54, 211, 217, 0.1);
                border-radius: 6px;
            }

            .modern-breadcrumb .breadcrumb-item.active i {
                color: #36d3d9;
            }

            .modern-breadcrumb .breadcrumb-item+.breadcrumb-item::before {
                content: "\f105";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                color: #9ca3af;
                margin: 0 0.25rem;
            }

            .room-detail-title {
                font-size: 2.5rem;
                font-weight: 800;
                color: #0f172b;
                margin-bottom: 1.5rem;
                line-height: 1.2;
                display: flex;
                align-items: center;
                gap: 1rem;
            }

            .room-detail-title i {
                color: #36d3d9;
                font-size: 2rem;
            }

            .room-meta-info {
                display: flex;
                flex-wrap: wrap;
                gap: 1.5rem;
                align-items: center;
                margin-bottom: 1rem;
            }

            .meta-item {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 14px;
                font-weight: 500;
                color: #374151;
                padding: 0.5rem 1rem;
                background: rgba(248, 250, 252, 0.8);
                border-radius: 8px;
                border: 1px solid #e5e7eb;
                transition: all 0.3s ease;
            }

            .meta-item:hover {
                background: rgba(54, 211, 217, 0.1);
                border-color: #36d3d9;
                transform: translateY(-1px);
            }

            .meta-item.primary {
                background: linear-gradient(135deg, #36d3d9, #2eb8be);
                color: white;
                border-color: #36d3d9;
                font-weight: 600;
            }

            .meta-item.primary:hover {
                background: linear-gradient(135deg, #2eb8be, #26a1a7);
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(54, 211, 217, 0.3);
            }

            .meta-item i {
                color: #36d3d9;
                font-size: 14px;
                width: 16px;
                text-align: center;
            }

            .meta-item.primary i {
                color: white;
            }

            .room-features-preview {
                margin-top: 1.5rem;
            }

            .feature-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 0.75rem;
                align-items: center;
            }

            .feature-tag {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.5rem 0.75rem;
                background: rgba(34, 197, 94, 0.1);
                color: #22c55e;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 500;
                border: 1px solid rgba(34, 197, 94, 0.2);
                transition: all 0.3s ease;
            }

            .feature-tag:hover {
                background: #22c55e;
                color: white;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
            }

            .feature-tag.more {
                background: rgba(156, 163, 175, 0.1);
                color: #6b7280;
                border-color: rgba(156, 163, 175, 0.2);
            }

            .feature-tag.more:hover {
                background: #6b7280;
                color: white;
                box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
            }

            .feature-tag i {
                font-size: 11px;
            }

            .room-price-section {
                text-align: right;
                padding: 2rem;
                background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
                border-radius: 20px;
                border: 1px solid rgba(54, 211, 217, 0.1);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                position: relative;
                overflow: hidden;
            }

            .room-price-section::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #36d3d9, #2eb8be, #36d3d9);
                background-size: 200% 100%;
                animation: gradientShift 3s ease infinite;
            }

            @keyframes gradientShift {

                0%,
                100% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }
            }

            .price-display {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                gap: 0.5rem;
            }

            .price-main {
                display: flex;
                align-items: baseline;
                gap: 0.5rem;
            }

            .price-currency {
                font-size: 1.5rem;
                font-weight: 600;
                color: #36d3d9;
            }

            .price-amount {
                font-size: 3rem;
                font-weight: 800;
                color: #0f172b;
                line-height: 1;
            }

            .price-period {
                font-size: 1rem;
                color: #6b7280;
                font-weight: 500;
            }

            .price-breakdown {
                margin-top: 0.5rem;
            }

            .price-breakdown small {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                font-size: 12px;
            }

            .quick-action-buttons {
                display: flex;
                gap: 0.75rem;
                justify-content: flex-end;
                flex-wrap: wrap;
            }

            .quick-action-buttons .btn {
                padding: 0.5rem 1rem;
                font-size: 13px;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 0.4rem;
            }

            .quick-action-buttons .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            }

            /* Responsive Design for Room Header */
            @media (max-width: 992px) {
                .room-detail-header {
                    flex-direction: column;
                    gap: 2rem;
                    text-align: center;
                }

                .room-price-section {
                    text-align: center;
                }

                .price-main {
                    justify-content: center;
                }

                .price-display {
                    align-items: center;
                }

                .room-meta-info {
                    justify-content: center;
                }

                .quick-action-buttons {
                    justify-content: center;
                }

                .feature-tags {
                    justify-content: center;
                }
            }

            @media (max-width: 768px) {
                .room-detail-title {
                    font-size: 2rem;
                    flex-direction: column;
                    gap: 0.5rem;
                    text-align: center;
                }

                .room-detail-title i {
                    font-size: 1.5rem;
                }

                .room-meta-info {
                    flex-direction: column;
                    gap: 0.75rem;
                    align-items: stretch;
                }

                .meta-item {
                    justify-content: center;
                    text-align: center;
                }

                .price-amount {
                    font-size: 2.5rem;
                }

                .room-price-section {
                    padding: 1.5rem;
                }

                .quick-action-buttons {
                    flex-direction: column;
                }
            }

            @media (max-width: 576px) {
                .room-detail-title {
                    font-size: 1.75rem;
                }

                .price-amount {
                    font-size: 2rem;
                }

                .feature-tags {
                    flex-direction: column;
                    align-items: stretch;
                }

                .feature-tag {
                    justify-content: center;
                }
            }

            .booking-form .form-group {
                position: relative;
                margin-bottom: 1.5rem;
            }

            .booking-form .form-label {
                font-weight: 600;
                color: #374151;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 14px;
            }

            .booking-form .form-label i {
                color: #36d3d9;
                font-size: 13px;
                width: 16px;
                text-align: center;
            }

            /* Input Group Enhancements */
            .booking-form .input-group {
                position: relative;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                transition: all 0.3s ease;
            }

            .booking-form .input-group:focus-within {
                box-shadow: 0 0 0 3px rgba(54, 211, 217, 0.1), 0 4px 12px rgba(0, 0, 0, 0.1);
                transform: translateY(-1px);
            }

            .booking-form .form-control,
            .booking-form .form-select {
                border: 2px solid #e5e7eb;
                border-radius: 12px;
                padding: 14px 16px;
                font-size: 15px;
                font-weight: 500;
                background: white;
                color: #374151;
                transition: all 0.3s ease;
                border-right: none;
            }

            .booking-form .form-control:focus,
            .booking-form .form-select:focus {
                border-color: #36d3d9;
                box-shadow: none;
                outline: none;
                background: #fafafa;
            }

            .booking-form .input-group-text {
                background: #f8fafc;
                border: 2px solid #e5e7eb;
                border-left: none;
                padding: 14px 16px;
                color: #36d3d9;
                font-size: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                min-width: 50px;
            }

            .booking-form .input-group:focus-within .input-group-text {
                border-color: #36d3d9;
                background: #36d3d9;
                color: white;
            }

            /* Enhanced Button Styles */
            .btn-book-now {
                background: linear-gradient(135deg, #36d3d9 0%, #2eb8be 100%);
                border: none;
                border-radius: 12px;
                padding: 16px 24px;
                color: white;
                font-weight: 600;
                font-size: 16px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 100%;
                position: relative;
                overflow: hidden;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(54, 211, 217, 0.3);
            }

            .btn-book-now::before {
                content: "";
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .btn-book-now:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(54, 211, 217, 0.4);
                background: linear-gradient(135deg, #2eb8be 0%, #26a1a7 100%);
            }

            .btn-book-now:hover::before {
                left: 100%;
            }

            .btn-book-now:active {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(54, 211, 217, 0.3);
            }

            .btn-book-now.disabled {
                background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
                cursor: not-allowed;
                opacity: 0.7;
                transform: none;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .btn-book-now.disabled:hover {
                transform: none;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            /* Loading State */
            .btn-book-now.loading {
                pointer-events: none;
                opacity: 0.8;
            }

            /* Unavailable Notice */
            .unavailable-notice {
                text-align: center;
                padding: 2rem;
                background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
                border-radius: 12px;
                border: 1px solid #fecaca;
                margin-bottom: 1rem;
            }

            .unavailable-notice i {
                font-size: 2rem;
                color: #ef4444;
                margin-bottom: 1rem;
                display: block;
            }

            .unavailable-notice p {
                color: #dc2626;
                font-weight: 500;
                margin-bottom: 1.5rem;
                font-size: 14px;
            }

            /* Enhanced Availability Check Form */
            .availability-check {
                margin-top: 2rem;
                padding: 1.5rem;
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                border-radius: 12px;
                border: 1px solid #e2e8f0;
            }

            .availability-check h6 {
                font-size: 14px;
                font-weight: 600;
                color: #0f172b;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .availability-check h6 i {
                color: #36d3d9;
                font-size: 12px;
            }

            .availability-form .form-group {
                margin-bottom: 1rem;
            }

            .availability-form .form-label {
                font-size: 13px;
                font-weight: 500;
                color: #374151;
                margin-bottom: 0.25rem;
            }

            .availability-form .form-control,
            .availability-form .form-select {
                padding: 10px 12px;
                font-size: 14px;
                border-radius: 8px;
                border: 1px solid #d1d5db;
            }

            .btn-check-availability {
                background: white;
                color: #374151;
                border: 2px solid #e5e7eb;
                padding: 10px 16px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                width: 100%;
            }

            .btn-check-availability:hover {
                background: #36d3d9;
                color: white;
                border-color: #36d3d9;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(54, 211, 217, 0.2);
            }

            /* Form Validation Styles */
            .form-control.is-valid,
            .form-select.is-valid {
                border-color: #22c55e;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2322c55e' d='m2.3 6.73.94-.94 1.96 1.96 2.66-2.66.94.94-3.6 3.6z'/%3e%3c/svg%3e");
                background-repeat: no-repeat;
                background-position: right 12px center;
                background-size: 16px;
            }

            .form-control.is-invalid,
            .form-select.is-invalid {
                border-color: #ef4444;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23ef4444'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6.7.7a.9.9 0 0 0 1.3 0l.7-.7a.9.9 0 0 1 1.3 0l1.4 1.4a.9.9 0 0 1 0 1.3l-.7.7a.9.9 0 0 0 0 1.3l.7.7a.9.9 0 0 1 0 1.3L11 9.3a.9.9 0 0 1-1.3 0l-.7-.7a.9.9 0 0 0-1.3 0l-.7.7a.9.9 0 0 1-1.3 0L3.7 8.9a.9.9 0 0 1 0-1.3l.7-.7a.9.9 0 0 0 0-1.3l-.7-.7a.9.9 0 0 1 0-1.3L5 3.6a.9.9 0 0 1 1.3 0z'/%3e%3c/svg%3e");
                background-repeat: no-repeat;
                background-position: right 12px center;
                background-size: 16px;
            }

            .invalid-feedback {
                display: block;
                width: 100%;
                margin-top: 0.25rem;
                font-size: 0.875rem;
                color: #ef4444;
                font-weight: 500;
            }

            .valid-feedback {
                display: block;
                width: 100%;
                margin-top: 0.25rem;
                font-size: 0.875rem;
                color: #22c55e;
                font-weight: 500;
            }

            /* Quick booking form enhancements */
            .quick-booking-form {
                display: inline;
            }

            .quick-booking-form .btn-room-action {
                width: 100%;
                margin: 0;
            }

            /* Responsive Design */
            @media (max-width: 768px) {

                .booking-form .form-control,
                .booking-form .form-select {
                    padding: 12px 14px;
                    font-size: 14px;
                }

                .booking-form .input-group-text {
                    padding: 12px 14px;
                    min-width: 45px;
                }

                .btn-book-now {
                    padding: 14px 20px;
                    font-size: 15px;
                }

                .availability-check {
                    padding: 1rem;
                }
            }
        </style>
    @endpush
@endsection