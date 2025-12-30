<div class="vertical-menu">
    <div data-simplebar class="h-100">

        <!-- LOGO -->
        <div class="navbar-brand-box">
            <a href="{{ url('/dashboard') }}" class="logo">
                <span>
                    <img src="{{ asset('assets/img/logo.svg') }}" alt="" height="50">
                </span>
                <i>
                    <img src="{{ asset('') }}" alt="" height="24">
                </i>
            </a>
        </div>

        <!-- SIDEBAR MENU -->
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title">Main Menu</li>

                <!-- Dashboard -->
                <li>
                    <a href="{{ url('/admin/dashboard') }}">
                        <i class="feather-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Reservation System</li>

                <!-- Rooms -->
                <li>
                    <a href="{{ url('/admin/rooms') }}">
                        <i class="feather-box"></i>
                        <span>Rooms</span>
                    </a>
                </li>

                <!-- Reservations -->
                <li>
                    <a href="{{ url('/admin/reservations') }}">
                        <i class="feather-calendar"></i>
                        <span>Reservations</span>
                    </a>
                </li>

                <!-- Customers -->
                <li>
                    <a href="{{ url('/admin/customers') }}">
                        <i class="feather-users"></i>
                        <span>Customers</span>
                    </a>
                </li>

                <li class="menu-title">Account</li>

                <!-- Logout -->
                <li>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="feather-log-out"></i>
                        <span>Logout</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </div>
    </div>
</div>