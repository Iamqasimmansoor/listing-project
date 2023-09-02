<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('meta-tags')
    <!-- Title -->
    <title>@yield('title')</title>

    @include('web.includes.style')
    @yield('custom-style')

</head>

<body>
    <div class="wrapper ovh">
        <div class="preloader"></div>

        @include('web.includes.header')

        <div class="body_content">
           
            @yield('content')

            <!-- Our Footer -->
            @include('web.includes.footer')
            <a class="scrollToHome" href="#"><i class="fas fa-angle-up"></i></a>
        </div>
    </div>
    <!-- Wrapper End -->
    @include('web.includes.script')
    @yield('custom-script')
    <script>
        var CSRFToken = '{{ csrf_token() }}';
    </script>
</body>

</html>
