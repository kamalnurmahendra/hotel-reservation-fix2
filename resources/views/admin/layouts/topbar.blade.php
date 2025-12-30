<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex align-items-center">
            <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>

            <div class="header-breadcumb">
                <h6 class="header-pretitle d-none d-md-block">
                    <i class="dripicons-arrow-thin-right"></i>
                </h6>
                <h2 class="header-title"></h2>
            </div>
        </div>

        <div class="d-flex align-items-center">

            <button type="button" class="btn btn-primary d-none d-lg-block ml-2">
                <i class="mdi mdi-pencil-outline mr-1"></i>
            </button>

            <!-- NOTIFICATION -->
            <div class="dropdown d-inline-block ml-2">
                <button type="button" class="btn header-item noti-icon" data-toggle="dropdown">
                    <i class="mdi mdi-bell-outline"></i>
                    <span class="badge badge-danger badge-pill"></span>
                </button>
            </div>

            <!-- USER -->
            <div class="dropdown d-inline-block ml-2">
                <button type="button" class="btn header-item" data-toggle="dropdown">
                    <img class="rounded-circle header-profile-user"
                        src="{{ asset('assets/images/users/avatar-1.jpg') }}">
                    <span class="d-none d-sm-inline-block ml-1"></span>
                    <i class="mdi mdi-chevron-down"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#"></a>
                    <a class="dropdown-item" href="#"></a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#">Logout</a>
                </div>
            </div>

        </div>
    </div>
</header>