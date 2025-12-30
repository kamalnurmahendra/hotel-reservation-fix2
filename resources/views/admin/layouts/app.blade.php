<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.layouts.head')
</head>

<body>
    <div id="layout-wrapper">

        @include('admin.layouts.sidebar')

        <div class="main-content">

            {{-- TOPBAR --}}
            @include('admin.layouts.topbar')

            <div class="page-content no-padding">
                <div class="container-fluid no-padding">

                    @yield('content')

                </div>
            </div>


            {{-- FOOTER --}}
            @include('admin.layouts.footer')

        </div>
    </div>

    @include('admin.layouts.script')
</body>

</html>