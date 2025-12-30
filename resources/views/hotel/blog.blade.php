@extends('layouts.hotel')

@section('title', 'Travel Blog - Places to Visit Near Our Hotel')

@section('content')
    <!-- Hero Section -->
    <section class="blog-hero bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Discover Jakarta</h1>
                    <p class="lead fs-5 mb-4">Explore amazing places and experiences near our hotel. From historical
                        landmarks to cultural sites, find your next adventure in the heart of Jakarta.</p>
                    <div class="hero-stats d-flex gap-4">
                        <div class="text-center">
                            <div class="h3 mb-0">{{ $blogs->total() }}</div>
                            <small>Travel Guides</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-0">{{ count($categories) }}</div>
                            <small>Categories</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-0">24/7</div>
                            <small>Support</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="hero-image">
                        <i class="fas fa-map-marked-alt fa-5x text-white opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section class="search-filter py-4 bg-light">
        <div class="container">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Search Places</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                            placeholder="Search destinations, landmarks, activities..." form="filterForm">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Category</label>
                    <select class="form-select" name="category" form="filterForm">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" form="filterForm" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
            <form id="filterForm" method="GET" action="{{ route('blog') }}" class="d-none"></form>
        </div>
    </section>

    <!-- Blog Posts Grid -->
    <section class="blog-posts py-5">
        <div class="container">
            @if($blogs->count() > 0)
                <div class="row g-4">
                    @foreach($blogs as $blog)
                        <div class="col-lg-4 col-md-6">
                            <article class="blog-card card h-100 border-0 shadow-sm hover-lift">
                                <div class="card-img-wrapper position-relative overflow-hidden">
                                    <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}"
                                        class="card-img-top blog-image">
                                    <div class="card-img-overlay d-flex align-items-end">
                                        <div class="category-badge">
                                            <span class="badge bg-primary">{{ $blog->category }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="blog-meta text-muted small mb-2">
                                        <span><i class="fas fa-calendar me-1"></i>{{ $blog->published_at->format('M d, Y') }}</span>
                                        <span class="ms-3"><i class="fas fa-eye me-1"></i>{{ $blog->views }} views</span>
                                    </div>
                                    <h5 class="card-title fw-bold mb-3">
                                        <a href="{{ route('blog.detail', $blog->slug) }}" class="text-decoration-none text-dark">
                                            {{ $blog->title }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted flex-grow-1">{{ $blog->excerpt }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i>{{ $blog->author }}
                                        </small>
                                        <a href="{{ route('blog.detail', $blog->slug) }}" class="btn btn-outline-primary btn-sm">
                                            Read More <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $blogs->appends(request()->query())->links() }}
                </div>
            @else
                <!-- No Results -->
                <div class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-search fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted">No travel guides found</h3>
                        <p class="text-muted mb-4">Try adjusting your search criteria or browse all categories.</p>
                        <a href="{{ route('blog') }}" class="btn btn-primary">
                            <i class="fas fa-list me-1"></i> View All Guides
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="mb-3">Ready to Explore Jakarta?</h2>
            <p class="lead mb-4">Let us help you plan your perfect itinerary. Contact our concierge for personalized
                recommendations.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Contact Concierge
                </a>
                <a href="{{ route('rooms') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-bed me-2"></i>Book Your Stay
                </a>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        .blog-hero {
            min-height: 400px;
            display: flex;
            align-items-center;
        }

        .hero-stats div {
            padding: 10px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .blog-card {
            transition: all 0.3s ease;
            overflow: hidden;
            border-radius: 15px;
        }

        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .blog-image {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .blog-card:hover .blog-image {
            transform: scale(1.05);
        }

        .card-img-overlay {
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .blog-card:hover .card-img-overlay {
            opacity: 1;
        }

        .category-badge {
            padding: 15px;
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .empty-state {
            max-width: 500px;
            margin: 0 auto;
        }

        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .blog-hero {
                text-align: center;
                padding: 60px 0;
            }

            .hero-stats {
                justify-content: center;
            }

            .display-4 {
                font-size: 2.5rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Smooth scrolling for anchor links
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-submit form on category change
            document.querySelector('select[name="category"]').addEventListener('change', function () {
                document.getElementById('filterForm').submit();
            });

            // Search on enter key
            document.querySelector('input[name="search"]').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    document.getElementById('filterForm').submit();
                }
            });

            // Add loading animation to cards
            const cards = document.querySelectorAll('.blog-card');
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