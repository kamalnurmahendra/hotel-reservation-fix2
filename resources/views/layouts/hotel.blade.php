<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Travolo Hotel</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles from index.html template -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hotel-styles.css') }}">

    @stack('styles')
</head>

<body>
    <!-- Mobile Menu -->
    <div class="vs-menu-wrapper">
        <div class="vs-menu-area text-center">
            <button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}" alt="Travolo"></a>
            </div>
            <div class="vs-mobile-menu">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('rooms') }}">Rooms</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    @auth
                        <li><a href="{{ route('reservations.my') }}">My Reservations</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>

    <!-- Header Area -->
    <header class="vs-header header-layout1">
        <div class="container">
            <div class="header-top">
                <div class="row justify-content-between align-items-center">
                    <div class="col d-none d-lg-block">
                        <ul class="header-contact">
                            <li><i class="fas fa-envelope"></i> <a
                                    href="mailto:info@travolohotel.com">info@travolohotel.com</a></li>
                            <li><i class="fas fa-phone-alt"></i> <a href="tel:+6202073885619">+62 020 7388 5619</a></li>
                        </ul>
                    </div>
                    <div class="col-auto">
                        <div class="header-social">
                            <a href="https://facebook.com"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://instagram.com"><i class="fab fa-instagram"></i></a>
                            <a href="https://pinterest.com"><i class="fab fa-pinterest-p"></i></a>
                            <a href="https://twitter.com"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                    <div class="col-auto d-flex">
                        <div class="header-dropdown">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink1"
                                data-bs-toggle="dropdown" aria-expanded="false">English</a>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                <li><a href="{{ route('language.switch', 'de') }}">German</a></li>
                                <li><a href="{{ route('language.switch', 'fr') }}">French</a></li>
                                <li><a href="{{ route('language.switch', 'it') }}">Italian</a></li>
                                <li><a href="{{ route('language.switch', 'lv') }}">Latvian</a></li>
                                <li><a href="{{ route('language.switch', 'es') }}">Spanish</a></li>
                                <li><a href="{{ route('language.switch', 'el') }}">Greek</a></li>
                            </ul>
                        </div>
                        @auth
                            <a class="user-btn" href="{{ route('reservations.my') }}"><i class="far fa-user-circle"></i></a>
                            <a class="user-btn" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                    class="fas fa-sign-out-alt"></i></a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        @else
                            <a class="user-btn" href="{{ route('login') }}"><i class="far fa-user-circle"></i></a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-wrapper">
            <div class="sticky-active">
                <div class="container position-relative z-index-common">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-auto">
                            <div class="vs-logo">
                                <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.svg') }}"
                                        alt="Travolo"></a>
                            </div>
                        </div>
                        <div class="col text-end text-xl-center">
                            <nav class="main-menu menu-style1 d-none d-lg-block">
                                <ul>
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li><a href="{{ route('rooms') }}">Rooms</a></li>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li><a href="{{ route('blog') }}">Blog</a></li>
                                    <li><a href="{{ route('contact') }}">Contact</a></li>
                                </ul>
                            </nav>
                            <button class="vs-menu-toggle d-inline-block d-lg-none"><i class="fal fa-bars"></i></button>
                        </div>
                        <div class="col-auto d-none d-xl-block">
                            <div class="header-btns">
                                <button class="searchBoxTggler"><i class="fal fa-search"></i></button>
                                @auth
                                    <a href="{{ route('reservations.my') }}" class="vs-btn style icon-circle"><i
                                            class="fas fa-calendar-alt"></i></a>
                                @else
                                    <a class="vs-btn style icon-circle" href="{{ route('login') }}"><i
                                            class="fas fa-user"></i></a>
                                    <a class="vs-btn style icon-circle" href="{{ route('register') }}"><i
                                            class="fas fa-user-plus"></i></a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Search Modal -->
    <div class="popup-search-box d-none d-lg-block">
        <button class="searchClose"><i class="fal fa-times"></i></button>
        <form action="{{ route('rooms') }}" method="GET">
            <input type="text" class="border-theme" placeholder="Search rooms and suites..." name="search">
            <button type="submit"><i class="fal fa-search"></i></button>
        </form>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Area -->
    <footer class="footer-wrapper footer-layout1" data-bg-src="{{ asset('assets/img/bg/footer-bg.jpg') }}">
        <div class="footer-top">
            <div class="shadow-color"></div>
            <div class="container">
                <div class="cta-style1">
                    <div class="row g-5 align-items-center justify-content-between">
                        <div class="col-lg-6">
                            <div class="cta-content">
                                <h2 class="cta-title">Ready to get started?</h2>
                                <p class="cta-text">Book your stay now and enjoy exclusive benefits</p>
                                <a href="{{ route('rooms') }}" class="vs-btn style2">Explore Rooms</a>
                            </div>
                        </div>
                        <div class="col-md-5 col-sm-6">
                            <div class="cta-image d-lg-block d-none">
                                <img src="{{ asset('assets/img/newsletter.png') }}" alt="CTA Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="widget-area">
            <div class="container">
                <div class="row g-5 justify-content-between">
                    <div class="col-md-6 col-xl-3">
                        <div class="widget footer-widget">
                            <div class="vs-widget-about">
                                <div class="footer-logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/img/white-logo.svg') }}"
                                            alt="Travolo" class="logo"></a>
                                </div>
                                <p class="footer-text">Experience luxury and comfort at our premium hotel. Book your
                                    stay now!</p>
                                <div class="social-style1">
                                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://pinterest.com" target="_blank"><i
                                            class="fab fa-pinterest-p"></i></a>
                                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-2">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Useful Links</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    <li><a href="{{ route('home') }}"><i class="fa-solid fa-angles-right"></i> Home</a>
                                    </li>
                                    <li><a href="{{ route('rooms') }}"><i class="fa-solid fa-angles-right"></i>
                                            Rooms</a></li>
                                    <li><a href="{{ route('about') }}"><i class="fa-solid fa-angles-right"></i> About
                                            Us</a>
                                    </li>
                                    <li><a href="{{ route('blog') }}"><i class="fa-solid fa-angles-right"></i> Blog</a>
                                    </li>
                                    <li><a href="{{ route('contact') }}"><i class="fa-solid fa-angles-right"></i>
                                            Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="widget footer-widget">
                            <h4 class="widget_title">Our Rooms & Resort</h4>
                            <div class="sidebar-gallery">
                                <a href="{{ asset('assets/img/footer/insta1.jpg') }}" class="popup-image"><img
                                        src="{{ asset('assets/img/footer/insta1.jpg') }}" alt="Gallery Image"
                                        class="w-100" />
                                </a>
                                <a href="{{ asset('assets/img/footer/insta2.jpg') }}" class="popup-image"><img
                                        src="{{ asset('assets/img/footer/insta2.jpg') }}" alt="Gallery Image"
                                        class="w-100" />
                                </a>
                                <a href="{{ asset('assets/img/footer/insta3.jpg') }}" class="popup-image"><img
                                        src="{{ asset('assets/img/footer/insta3.jpg') }}" alt="Gallery Image"
                                        class="w-100" />
                                </a>
                                <a href="{{ asset('assets/img/footer/insta4.jpg') }}" class="popup-image"><img
                                        src="{{ asset('assets/img/footer/insta4.jpg') }}" alt="Gallery Image"
                                        class="w-100" />
                                </a>
                                <a href="{{ asset('assets/img/footer/insta5.jpg') }}" class="popup-image"><img
                                        src="{{ asset('assets/img/footer/insta5.jpg') }}" alt="Gallery Image"
                                        class="w-100" />
                                </a>
                                <a href="{{ asset('assets/img/footer/insta6.jpg') }}" class="popup-image"><img
                                        src="{{ asset('assets/img/footer/insta6.jpg') }}" alt="Gallery Image"
                                        class="w-100" />
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="widget footer-widget">
                            <h4 class="widget_title">Subscribe</h4>
                            <form class="newsletter-form">
                                <p class="form_text">Subscribe Our Newsletter For Getting Quick Updates</p>
                                <input class="form-control" type="email" placeholder="Your Email Address">
                                <button type="submit" class="vs-btn">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright-wrap">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-auto">
                        <p class="copyright-text">Copyright &copy; {{ date('Y') }} <a href="{{ route('home') }}">Nisrina
                                & Lely</a>. All Rights Reserved</p>
                    </div>
                    <div class="col-auto d-none d-lg-block">
                        <div class="copyright-menu">
                            <ul class="list-unstyled">
                                <li><a href="#">Privacy</a></li>
                                <li><a href="#">Terms & Conditions</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll To Top -->
    <a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>

    <!-- JavaScript -->
    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/circle-progress.min.js') }}"></script>
    <script src="{{ asset('assets/js/imagesLoaded.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        // Add active class to current page in navigation
        document.addEventListener('DOMContentLoaded', function () {
            const currentPath = window.location.pathname;
            const navItems = document.querySelectorAll('.main-menu a');

            navItems.forEach(item => {
                if (item.getAttribute('href') === currentPath) {
                    item.parentElement.classList.add('active');
                }
            });

            // Smooth scroll for anchor links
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
    </script>

    @stack('scripts')
</body>

</html>