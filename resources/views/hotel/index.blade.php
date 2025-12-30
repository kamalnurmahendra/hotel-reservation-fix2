@extends('layouts.hotel')

@section('title', 'Home')

@section('content')
    <!-- Hero Area Start -->
    <section class="hero-layout" data-bg-src="{{ asset('assets/img/banner/banner-bg-1.png') }}">
        <div class="hero-mask">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <span class="hero-subtitle">Luxury Experience</span>
                            <h1 class="hero-title">Experience Ultimate Comfort & Luxury</h1>
                            <p class="hero-text">Where every detail is crafted for your perfect stay. Discover exceptional
                                service, breathtaking views, and unforgettable memories at Travolo Hotel.</p>
                            <a href="{{ route('rooms') }}" class="vs-btn style4">Explore Rooms</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-img">
                            <img class="img1" src="{{ asset('assets/img/banner/banner-img-1-1.jpg') }}" alt="hero">
                            <img class="img2" src="{{ asset('assets/img/banner/banner-img-1-2.jpg') }}" alt="hero">
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-bottom">
                <div class="container">
                    <form action="{{ route('availability.check') }}" method="GET" class="hero-form">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Check-in</label>
                                    <input type="date" name="check_in" required>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Check-out</label>
                                    <input type="date" name="check_out" required>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-user-friends"></i> Guests</label>
                                    <select class="form-select" id="guests" name="guests">
                                        <option value="1">1 Guest</option>
                                        <option value="2" selected>2 Guests</option>
                                        <option value="3">3 Guests</option>
                                        <option value="4">4 Guests</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="form-group d-flex align-items-end">
                                    <button class="vs-btn style4 w-100">Check Availability</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Area End -->

    <!-- About Blog Area Start -->
    <div class="space-top space-extra-bottom blog-wrapper1 shape-mockup-wrap">
        <div class="shape-mockup d-none d-xl-block spin z-index-negative" data-top="-5%" data-left="-5%">
            <img src="{{ asset('assets/img/shape/circle1.png') }}" alt="circle">
        </div>
        <div class="shape-mockup d-none d-xl-block jump z-index-negative" data-bottom="5%" data-right="5%">
            <img src="{{ asset('assets/img/shape/Dot.png') }}" alt="Dots">
        </div>
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xxl-6 col-xl-7 col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="title-area">
                        <span class="sec-subtitle">Hotel Essentials Tips</span>
                        <h2 class="sec-title h1">Awesome Tips That Makes Your Stay Beautiful</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($blogs as $blog)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="blog-style4">
                            <div class="blog-image">
                                <img src="{{ asset($blog->featured_image ?? 'assets/img/blog/default.jpg') }}"
                                    alt="{{ $blog->title }}">
                                <div class="category-tag"><a href="#"><i class="fas fa-tag"></i> {{ $blog->category }}</a></div>
                            </div>
                            <div class="blog-content" data-bg-src="{{ asset('assets/img/shape/blog-bg.png') }}">
                                <a class="blog-date" href="#"><i class="far fa-calendar-alt"></i>
                                    {{ $blog->published_at->format('M d, Y') }}</a>
                                <h3 class="blog-title"><a href="{{ route('blog.detail', $blog->slug) }}">{{ $blog->title }}</a>
                                </h3>
                                <p class="blog-text">{{ Str::limit($blog->excerpt, 100) }}</p>
                                <a class="vs-btn style4" href="{{ route('blog.detail', $blog->slug) }}">Read More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center pt-lg-2">
                <a href="{{ route('blog') }}" class="vs-btn">View All Blogs</a>
            </div>
        </div>
    </div>
    <!-- About Blog Area End -->

    <!-- Room Package Area Start -->
    <section class="space bg-light shape-mockup-wrap" data-bg-src="{{ asset('assets/img/shape/Bg.png') }}">
        <div class="shape-mockup d-none d-xl-block jump z-index-negative" data-bottom="20%" data-left="5%">
            <img src="{{ asset('assets/img/shape/Dot.png') }}" alt="Dots">
        </div>
        <div class="shape-mockup d-none d-xl-block spin z-index-negative" data-bottom="-5%" data-right="-5%">
            <img src="{{ asset('assets/img/shape/circle1.png') }}" alt="Circle">
        </div>
        <div class="shape-mockup d-none d-xl-block ripple-animation z-index-negative" data-top="10%" data-left="10%">
            <img src="{{ asset('assets/img/shape/Plane.png') }}" alt="plane">
        </div>
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-6 col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="title-area">
                        <span class="sec-subtitle">Featured Rooms</span>
                        <h2 class="sec-title h1">Best Luxury Rooms</h2>
                        <p class="sec-text">Experience luxury in every detail. Our rooms are designed for ultimate comfort
                            and relaxation.</p>
                    </div>
                </div>
            </div>
            <div class="row vs-carousel" data-slide-show="4" data-arrows="false" data-lg-slide-show="3"
                data-md-slide-show="2" data-sm-slide-show="1">
                @foreach($rooms as $room)
                    <div class="col-xl-3 col-lg-6 col-sm-6">
                        <div class="package-style1">
                            <div class="package-img">
                                <a href="{{ route('room.detail', $room->id) }}">
                                    @if($room->images && count($room->images) > 0)
                                        <img class="w-100" src="{{ asset($room->images[0]) }}" alt="{{ $room->room_type }}">
                                    @else
                                        <img class="w-100" src="{{ asset('images/default-room.jpg') }}" alt="Default Room">
                                    @endif
                                </a>
                            </div>
                            <div class="package-content">
                                <div class="package-review">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <h3 class="package-title"><a
                                        href="{{ route('room.detail', $room->id) }}">{{ $room->room_type }}</a></h3>
                                <p class="package-text">{{ Str::limit($room->description, 100) }}</p>
                                <div class="package-meta">
                                    <a href="#"><i class="fas fa-user"></i> {{ $room->capacity ?? 2 }} Guests</a>
                                    <a href="#"><i class="fas fa-ruler-combined"></i> {{ $room->size ?? '45' }} m²</a>
                                </div>
                                <div class="package-footer">
                                    <span class="package-price">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                                        <span class="text-muted">/night</span></span>
                                    <a href="{{ route('room.detail', $room->id) }}" class="vs-btn style4">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center pt-lg-2">
                <a href="{{ route('rooms') }}" class="vs-btn">View More Rooms</a>
            </div>
        </div>
    </section>
    <!-- Room Package Area End -->

    <!-- Features Area Start -->
    <section class="space-extra-bottom features-section">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-xl-6 col-lg-8">
                    <div class="title-area">
                        <span class="sec-subtitle">Hotel Features</span>
                        <h2 class="sec-title h1">Experience Luxury Amenities</h2>
                        <p class="sec-text">Discover the exceptional services and facilities that make your stay
                            unforgettable.</p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                    <div class="features-style1">
                        <div class="features-content">
                            <div class="feature-icon">
                                <i class="fas fa-spa"></i>
                            </div>
                            <h3 class="features-title">Luxury Spa</h3>
                            <p class="features-text">Full-service spa and wellness center for ultimate relaxation.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                    <div class="features-style1">
                        <div class="features-content">
                            <div class="feature-icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h3 class="features-title">Fine Dining</h3>
                            <p class="features-text">Multiple restaurants with international cuisine.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                    <div class="features-style1">
                        <div class="features-content">
                            <div class="feature-icon">
                                <i class="fas fa-dumbbell"></i>
                            </div>
                            <h3 class="features-title">Fitness Center</h3>
                            <p class="features-text">24/7 gym with modern equipment and personal trainers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-6 col-12">
                    <div class="features-style1">
                        <div class="features-content">
                            <div class="feature-icon">
                                <i class="fas fa-concierge-bell"></i>
                            </div>
                            <h3 class="features-title">Concierge</h3>
                            <p class="features-text">Personalized service 24 hours a day for all your needs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Area End -->

    <!-- Special Offer Area Start -->
    <section class="special-offer-section space position-relative" data-bg-src="{{ asset('assets/img/bg/offer-bg.jpg') }}">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-xxl-5 col-xl-5 col-lg-6 col-md-6">
                    <div class="title-area white-title mb-md-0">
                        <span class="sec-subtitle">Special Deal</span>
                        <h2 class="sec-title h1">Get Special Offer</h2>
                        <p class="sec-text">Book your stay now and get exclusive discounts and special benefits. Limited
                            time offer!</p>
                        <a href="{{ route('rooms') }}" class="vs-btn style2 special-offer-btn">Book Now</a>
                    </div>
                </div>
                <div class="col-xxl-5 col-xl-5 col-lg-6 col-md-6">
                    <div class="img-box1">
                        <img class="img-1-1 offer-main-img" src="{{ asset('assets/img/shape/offer-1-1.png') }}"
                            alt="Offer image">
                        <div class="img-1-2 d-none d-xxl-block">
                            <img class="offer-secondary-img" src="{{ asset('assets/img/shape/bag.png') }}" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Special Offer Area End -->

    <!-- Testimonial Area Start -->
    <section class="space testimonial-style1 fadeInUp" data-bg-src="{{ asset('assets/img/bg/testimonial-bg.jpg') }}">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-xxl-5 col-xl-5">
                    <div class="title-area fadeInUp">
                        <span class="sec-subtitle">Client Reviews</span>
                        <h2 class="sec-title h1">What's Our Client's Words</h2>
                        <p class="sec-text">Read what our guests say about their experience at Travolo Hotel.</p>
                        <a href="{{ route('contact') }}" class="vs-btn style3">Leave Review</a>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-7">
                    <div class="testi-style1 fadeInUp">
                        <div class="testi-avaters vs-slider-tab" data-asnavfor="#testId">
                            <button class="tab-btn active"><img src="{{ asset('assets/img/testimonial/avater-1-1.jpg') }}"
                                    alt="avater" /></button>
                            <button class="tab-btn"><img src="{{ asset('assets/img/testimonial/avater-1-2.jpg') }}"
                                    alt="avater" /></button>
                            <button class="tab-btn"><img src="{{ asset('assets/img/testimonial/avater-1-3.jpg') }}"
                                    alt="avater" /></button>
                        </div>
                        <div class="testi-shape"></div>
                        <div class="vs-carousel" id="testId" data-slide-show="1" data-fade="true">
                            <div class="position-relative z-index-common">
                                <div class="testi-quote">
                                    <img src="{{ asset('assets/img/shape/quote1.png') }}" alt="quote">
                                </div>
                                <div class="testi-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <p class="testi-text">"Amazing experience! The staff was incredibly helpful and the room was
                                    luxurious. Will definitely come back!"</p>
                                <div class="testi-avater">
                                    <img src="{{ asset('assets/img/testimonial/avater-1-1.jpg') }}" alt="customer image">
                                </div>
                                <h3 class="testi-name">Andre Smith</h3>
                                <span class="testi-degi">Business Traveler</span>
                            </div>
                            <div class="position-relative z-index-common">
                                <div class="testi-quote">
                                    <img src="{{ asset('assets/img/shape/quote1.png') }}" alt="quote">
                                </div>
                                <div class="testi-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testi-text">"Perfect location and exceptional service. The spa treatments were
                                    heavenly!"</p>
                                <div class="testi-avater">
                                    <img src="{{ asset('assets/img/testimonial/avater-1-2.jpg') }}" alt="customer image">
                                </div>
                                <h3 class="testi-name">John Davis</h3>
                                <span class="testi-degi">Family Vacation</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Area End -->
@endsection