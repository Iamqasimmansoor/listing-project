<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="iMzyN_ynlP8i1yM2yWW0wJWKnOPHaxyyX7ylF9wrA2o" />
    @yield('meta-tags')
    <!-- Title -->
    <title>@yield('title')</title>

    @include('web.includes.style')
    @yield('custom-style')

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-97XMV743DZ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
      
        gtag('config', 'G-97XMV743DZ');
      </script>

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
