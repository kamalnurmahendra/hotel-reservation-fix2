@extends('layouts.hotel')

@section('title', $blog->title . ' - Travel Blog')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
                <li class="breadcrumb-item active">{{ $blog->title }}</li>
            </ol>
        </div>
    </nav>

    <!-- Article Header -->
    <section class="article-header py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="category-badge mb-3">
                        <span class="badge bg-primary px-3 py-2">{{ $blog->category }}</span>
                    </div>
                    <h1 class="display-5 fw-bold mb-4">{{ $blog->title }}</h1>
                    <p class="lead text-muted mb-4">{{ $blog->excerpt }}</p>
                    <div class="article-meta d-flex justify-content-center gap-4 text-muted">
                        <span><i class="fas fa-calendar me-1"></i>{{ $blog->published_at->format('F d, Y') }}</span>
                        <span><i class="fas fa-user me-1"></i>{{ $blog->author }}</span>
                        <span><i class="fas fa-eye me-1"></i>{{ $blog->views }} views</span>
                        <span><i class="fas fa-clock me-1"></i>{{ ceil(str_word_count(strip_tags($blog->content)) / 200) }}
                            min read</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Image -->
    <section class="featured-image">
        <div class="container-fluid px-0">
            <div class="row g-0">
                <div class="col-12">
                    <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}" class="img-fluid w-100"
                        style="height: 500px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <section class="article-content py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="article-body">
                        {!! $blog->content !!}
                    </div>

                    <!-- Social Share -->
                    <div class="social-share mt-5 pt-4 border-top">
                        <h5 class="mb-3">Share this article</h5>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank"
                                class="btn btn-outline-primary">
                                <i class="fab fa-facebook-f me-1"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($blog->title) }}"
                                target="_blank" class="btn btn-outline-info">
                                <i class="fab fa-twitter me-1"></i> Twitter
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($blog->title . ' ' . url()->current()) }}"
                                target="_blank" class="btn btn-outline-success">
                                <i class="fab fa-whatsapp me-1"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="article-tags mt-4">
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-tag me-1"></i>{{ $blog->category }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Articles -->
    @if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
        <section class="related-articles bg-light py-5">
            <div class="container">
                <div class="section-title text-center mb-5">
                    <h2 class="display-6 fw-bold">More Places to Visit</h2>
                    <p class="text-muted">Discover other amazing destinations in Jakarta</p>
                </div>
                <div class="row g-4">
                    @foreach($relatedBlogs as $relatedBlog)
                        <div class="col-lg-4 col-md-6">
                            <article class="related-card card h-100 border-0 shadow-sm hover-lift">
                                <div class="card-img-wrapper position-relative overflow-hidden">
                                    <img src="{{ asset($relatedBlog->featured_image) }}" alt="{{ $relatedBlog->title }}"
                                        class="card-img-top related-image">
                                    <div class="card-img-overlay d-flex align-items-end">
                                        <div class="category-badge">
                                            <span class="badge bg-primary">{{ $relatedBlog->category }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-2">
                                        <a href="{{ route('blog.detail', $relatedBlog->slug) }}"
                                            class="text-decoration-none text-dark">
                                            {{ $relatedBlog->title }}
                                        </a>
                                    </h6>
                                    <p class="card-text text-muted small">{{ Str::limit($relatedBlog->excerpt, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>{{ $relatedBlog->published_at->format('M d, Y') }}
                                        </small>
                                        <a href="{{ route('blog.detail', $relatedBlog->slug) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Call to Action -->
    <section class="cta-section bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="mb-3">Ready to Visit This Place?</h2>
            <p class="lead mb-4">Let our concierge help you plan your visit to {{ explode(':', $blog->title)[0] }}. We can
                arrange transportation, guides, and make reservations.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Get Travel Tips
                </a>
                <a href="{{ route('rooms') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-bed me-2"></i>Book Your Stay
                </a>
                <a href="tel:+62211234567" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone me-2"></i>Call Concierge
                </a>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .article-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .category-badge .badge {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .article-meta span {
            display: inline-flex;
            align-items: center;
        }

        .featured-image img {
            filter: brightness(0.9);
        }

        .article-body {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .article-body h2,
        .article-body h3,
        .article-body h4 {
            color: #2c3e50;
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .article-body ul {
            padding-left: 1.5rem;
        }

        .article-body li {
            margin-bottom: 0.5rem;
        }

        .social-share {
            border-top: 2px solid #e9ecef !important;
        }

        .related-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .related-image {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .related-card:hover .related-image {
            transform: scale(1.05);
        }

        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .article-header {
                padding: 40px 0;
            }

            .display-5 {
                font-size: 2.2rem;
            }

            .featured-image img {
                height: 300px;
            }

            .social-share .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .cta-section .d-flex {
                flex-direction: column;
                align-items: center;
            }

            .cta-section .btn {
                width: 100%;
                max-width: 300px;
            }
        }

        /* Print Styles */
        @media print {

            .breadcrumb,
            .social-share,
            .cta-section,
            .related-articles {
                display: none !important;
            }

            .article-body {
                font-size: 14px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

            // Add reading progress indicator
            const article = document.querySelector('.article-body');
            if (article) {
                const progressBar = document.createElement('div');
                progressBar.className = 'reading-progress';
                progressBar.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 0%;
                    height: 3px;
                    background: linear-gradient(90deg, #007bff, #28a745);
                    z-index: 1000;
                    transition: width 0.3s ease;
                `;
                document.body.appendChild(progressBar);

                window.addEventListener('scroll', () => {
                    const articleRect = article.getBoundingClientRect();
                    const articleTop = articleRect.top + window.pageYOffset;
                    const articleHeight = articleRect.height;
                    const windowHeight = window.innerHeight;
                    const scrollTop = window.pageYOffset;

                    const progress = Math.min(100, Math.max(0,
                        ((scrollTop - articleTop + windowHeight) / articleHeight) * 100
                    ));

                    progressBar.style.width = progress + '%';
                });
            }

            // Add animation to related cards
            const relatedCards = document.querySelectorAll('.related-card');
            relatedCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 150);
            });
        });
    </script>
@endpush