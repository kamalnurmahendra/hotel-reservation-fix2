@extends('layouts.hotel')

@section('title', 'Rooms & Suites')

@section('content')
    <section class="rooms-section">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header text-center mb-5">
                <h1 class="rooms-title">Rooms & Suites</h1>
                <p class="rooms-subtitle">Discover our comfortable and luxurious accommodations</p>
            </div>

            <!-- Room Filters -->
            <div class="modern-filter-card">
                <div class="filter-header">
                    <h3><i class="fas fa-filter"></i> Filter Rooms</h3>
                    <div class="filter-actions">
                        <a href="{{ route('rooms') }}" class="btn-reset">
                            <i class="fas fa-times"></i> Clear All
                        </a>
                    </div>
                </div>
                <form method="GET" action="{{ route('rooms') }}" class="modern-filter-form">
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-bed"></i>
                                Room Type
                            </label>
                            <select name="type" class="modern-select">
                                <option value="">All Types</option>
                                <option value="standard" {{ request('type') == 'standard' ? 'selected' : '' }}>Standard Room
                                </option>
                                <option value="deluxe" {{ request('type') == 'deluxe' ? 'selected' : '' }}>Deluxe Room
                                </option>
                                <option value="suite" {{ request('type') == 'suite' ? 'selected' : '' }}>Suite</option>
                                <option value="presidential" {{ request('type') == 'presidential' ? 'selected' : '' }}>
                                    Presidential Suite</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-dollar-sign"></i>
                                Price Range
                            </label>
                            <select name="price" class="modern-select">
                                <option value="">Any Price</option>
                                <option value="0-500000" {{ request('price') == '0-500000' ? 'selected' : '' }}>Rp 0 - Rp
                                    500.000</option>
                                <option value="500000-1000000" {{ request('price') == '500000-1000000' ? 'selected' : '' }}>Rp
                                    500.000 - Rp 1.000.000</option>
                                <option value="1000000-2000000" {{ request('price') == '1000000-2000000' ? 'selected' : '' }}>
                                    Rp 1.000.000 - Rp 2.000.000</option>
                                <option value="2000000+" {{ request('price') == '2000000+' ? 'selected' : '' }}>Rp 2.000.000+
                                </option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-users"></i>
                                Capacity
                            </label>
                            <select name="capacity" class="modern-select">
                                <option value="">Any</option>
                                <option value="1" {{ request('capacity') == '1' ? 'selected' : '' }}>1 Guest</option>
                                <option value="2" {{ request('capacity') == '2' ? 'selected' : '' }}>2 Guests</option>
                                <option value="3" {{ request('capacity') == '3' ? 'selected' : '' }}>3 Guests</option>
                                <option value="4" {{ request('capacity') == '4' ? 'selected' : '' }}>4+ Guests</option>
                            </select>
                        </div>
                        <div class="filter-group filter-actions-group">
                            <button type="submit" class="btn-filter-submit">
                                <i class="fas fa-search"></i>
                                Search Rooms
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Active Filters Display -->
            @if(request()->anyFilled(['type', 'price', 'capacity']))
                <div class="active-filters">
                    <div class="active-filters-header">
                        <span class="active-filters-title">
                            <i class="fas fa-tags"></i>
                            Active Filters:
                        </span>
                        <a href="{{ route('rooms') }}" class="clear-all-filters">
                            <i class="fas fa-times"></i>
                            Clear All
                        </a>
                    </div>
                    <div class="active-filters-list">
                        @if(request('type'))
                            <span class="active-filter-tag">
                                Type: {{ ucfirst(request('type')) }}
                                <a
                                    href="{{ request()->url() }}?{{ http_build_query(array_merge(request()->query(), ['type' => null])) }}"><i
                                        class="fas fa-times"></i></a>
                            </span>
                        @endif
                        @if(request('price'))
                            <span class="active-filter-tag">
                                Price: {{ str_replace('-', ' - ', request('price')) }}
                                <a
                                    href="{{ request()->url() }}?{{ http_build_query(array_merge(request()->query(), ['price' => null])) }}"><i
                                        class="fas fa-times"></i></a>
                            </span>
                        @endif
                        @if(request('capacity'))
                            <span class="active-filter-tag">
                                Capacity: {{ request('capacity') }} Guest{{ request('capacity') > 1 ? 's' : '' }}
                                <a
                                    href="{{ request()->url() }}?{{ http_build_query(array_merge(request()->query(), ['capacity' => null])) }}"><i
                                        class="fas fa-times"></i></a>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Results Count -->
            <div class="results-info">
                <div class="results-count">
                    <i class="fas fa-hotel"></i>
                    Showing {{ $rooms->count() }} of {{ $rooms->total() }} rooms
                </div>
                <div class="results-sort">
                    <select class="sort-select"
                        onchange="window.location.href='{{ request()->url() }}?{{ http_build_query(array_merge(request()->query(), ['sort' => ''])) }}'.replace(/sort=&/, '').replace(/&sort=\w+/, '') + 'sort=' + this.value">
                        <option value="" {{ !request('sort') ? 'selected' : '' }}>Sort by</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High
                        </option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low
                        </option>
                        <option value="capacity" {{ request('sort') == 'capacity' ? 'selected' : '' }}>Capacity</option>
                    </select>
                </div>
            </div>

            <!-- Rooms Grid -->
            @if($rooms->count() > 0)
                <div class="rooms-grid">
                    @foreach($rooms as $room)
                        <div class="room-card" data-room-id="{{ $room->id }}">
                            <div class="room-image-container">
                                <a href="{{ route('room.detail', $room->id) }}" class="room-image-link">
                                    @if($room->images && count($room->images) > 0)
                                        <img src="{{ asset($room->images[0]) }}" alt="{{ $room->room_type }}" class="room-image" />
                                    @else
                                        <img src="{{ asset('images/default-room.jpg') }}" alt="Default Room" class="room-image" />
                                    @endif
                                </a>
                                <div class="room-badges">
                                    <span class="room-price">
                                        <i class="fas fa-tag"></i>
                                        Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                                    </span>
                                    @if(!$room->is_available)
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
                                <div class="room-quick-actions">
                                    <button class="quick-action-btn favorite-btn" data-room-id="{{ $room->id }}"
                                        title="Add to Favorites">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="quick-action-btn share-btn" data-room-id="{{ $room->id }}" title="Share Room">
                                        <i class="fas fa-share-alt"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="room-content">
                                <div class="room-header">
                                    <h3 class="room-title">
                                        <a href="{{ route('room.detail', $room->id) }}">{{ $room->room_type }}</a>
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
                                        <span>{{ $room->capacity }} Guest{{ $room->capacity > 1 ? 's' : '' }}</span>
                                    </div>
                                    <div class="room-detail-item">
                                        <i class="fas fa-bed"></i>
                                        <span>{{ ucfirst($room->room_type) }} Room</span>
                                    </div>
                                    <div class="room-detail-item">
                                        <i class="fas fa-ruler-combined"></i>
                                        <span>35 m²</span>
                                    </div>
                                </div>
                                <div class="room-description">
                                    <p>{{ Str::limit($room->description, 120) }}</p>
                                </div>
                                @if(!empty($room->amenities))
                                    <div class="room-amenities">
                                        <div class="amenities-header">
                                            <span class="amenities-title">
                                                <i class="fas fa-star"></i>
                                                Amenities
                                            </span>
                                        </div>
                                        <div class="amenities-grid">
                                            @php
                                                // Ensure amenities is an array
                                                $amenities = is_array($room->amenities) ? $room->amenities : [];
                                                // Take maximum 4 amenities for better display
                                                $displayAmenities = array_slice($amenities, 0, 4);
                                            @endphp
                                            @foreach($displayAmenities as $amenity)
                                                <div class="amenity-item">
                                                    <i class="fas fa-check-circle"></i>
                                                    <span>{{ $amenity }}</span>
                                                </div>
                                            @endforeach
                                            @if(count($amenities) > 4)
                                                <div class="amenity-more">
                                                    <i class="fas fa-plus-circle"></i>
                                                    <span>+{{ count($amenities) - 4 }} more</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                <div class="room-footer">
                                    <div class="room-actions">
                                        <a href="{{ route('room.detail', $room->id) }}" class="btn-room-action view-details">
                                            <i class="fas fa-eye"></i>
                                            <span>View Details</span>
                                        </a>
                                        @if($room->is_available)
                                            <form action="{{ route('reservation.create', $room->id) }}" method="GET"
                                                class="quick-booking-form">
                                                <input type="hidden" name="check_in" value="{{ date('Y-m-d') }}">
                                                <input type="hidden" name="check_out" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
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
            @else
                <div class="no-rooms-found">
                    <div class="no-rooms-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h3>No Rooms Found</h3>
                    <p>Sorry, no rooms match your current filter criteria. Try adjusting your filters to see more results.</p>
                    <a href="{{ route('rooms') }}" class="btn-show-all">
                        <i class="fas fa-list"></i>
                        Show All Rooms
                    </a>
                </div>
            @endif

            <!-- Pagination -->
            @if($rooms->hasPages())
                <div class="modern-pagination">
                    <div class="pagination-info">
                        <span class="pagination-text">
                            Showing {{ $rooms->firstItem() ?? 0 }} to {{ $rooms->lastItem() ?? 0 }} of {{ $rooms->total() }}
                            results
                        </span>
                    </div>
                    <div class="pagination-wrapper">
                        {{ $rooms->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection