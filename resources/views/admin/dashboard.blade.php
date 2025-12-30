@extends('admin.layouts.app')

@section('content')
    <div class="main-content">

        <!-- HEADER -->
        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>

                    <div class="header-breadcumb">
                        <h6 class="header-pretitle d-none d-md-block">
                            Admin <i class="dripicons-arrow-thin-right"></i> Dashboard
                        </h6>
                        <h2 class="header-title">Hotel Reservation Dashboard</h2>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <div class="page-content p-0">
            <div class="container-fluid p-0">


                <!-- STAT CARDS -->
                <div class="row no-margin">

                    <!-- Total Rooms -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">Total Rooms</h6>
                                <h3>{{ $totalRooms ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Available Rooms -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">Available Rooms</h6>
                                <h3>{{ $availableRooms ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Today Reservations -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">Today Reservations</h6>
                                <h3>{{ $todayReservations ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Total Customers -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase">Total Customers</h6>
                                <h3>{{ $totalCustomers ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- LATEST RESERVATIONS -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title">Latest Reservations</h4>
                                <p class="text-muted mb-3">Recent hotel reservations</p>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Customer</th>
                                                <th>Room</th>
                                                <th>Check In</th>
                                                <th>Check Out</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($reservations ?? [] as $reservation)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $reservation->guest_name }}</td>
                                                    <td>{{ $reservation->room->room_number ?? '-' }}</td>
                                                    <td>{{ $reservation->check_in->format('Y-m-d') }}</td>
                                                    <td>{{ $reservation->check_out->format('Y-m-d') }}</td>
                                                    <td>
                                                        <span class="badge badge-success">
                                                            {{ $reservation->status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">
                                                        No reservations found
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- FOOTER -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6"></div>
                </div>
            </div>
        </footer>

    </div>
@endsection