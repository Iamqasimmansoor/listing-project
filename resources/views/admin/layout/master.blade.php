<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        <title>@yield('title')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @include('admin.includes.style')

        @yield('custom-style')

    </head>

    <body data-sidebar="dark" data-layout-mode="light">

        <div class="loading-bar"></div>

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            @include('admin.includes.header')

            <!-- ========== Left Sidebar Start ========== -->
            @include('admin.includes.sidemenu')
            <!-- Left Sidebar End -->

            

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        @yield('content')
                        
                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                @include('admin.includes.footer')
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        {{-- Modals --}}
        @yield('modals')

        <!-- JAVASCRIPT -->
        @include('admin.includes.script')

        @yield('custom-script')
        <script>
            var CSRFToken = '{{ csrf_token() }}';
        </script>
    </body>

</html>