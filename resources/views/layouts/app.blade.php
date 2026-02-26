<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">    <meta name="author" content="Budaak Korporaat">
    <meta name="description" content="@yield('meta_description', 'Budaak Korporaat - Creative Agency berbasis di Banda Aceh, Indonesia. Layanan Grafis, Motion, Video, Live Streaming, dan Fotografi.')">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="@yield('title', 'Budaak Korporaat') | Creative Agency">
    <meta property="og:description" content="@yield('meta_description', 'Creative Agency Banda Aceh - Grafis, Video, Motion, Fotografi')">
    <meta property="og:type" content="website">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
    <title>@yield('title', 'Budaak Korporaat') | Creative Agency Banda Aceh</title>
    <!-- Icon fonts -->
    <link href="{{ asset('assets/css/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/flaticon.css') }}" rel="stylesheet">
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Plugins for this template -->
    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.theme.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/slick-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/swiper.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/owl.transitions.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/jquery.fancybox.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/odometer-theme-default.css') }}" rel="stylesheet">    <!-- Custom styles for this template -->
    <link href="{{ asset('assets/sass/style.css') }}" rel="stylesheet">
    <!-- Vite: Tailwind CSS + Custom JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- start preloader -->
        @include('partials.preloader')
        <!-- end preloader -->

        <!--  cursor style -->
        <div class="cursor"></div>        <!-- Start header -->
        @include('partials.header', ['headerStyle' => trim($__env->yieldContent('headerStyle', 'wpo-site-header-s4'))])
        <!-- end of header -->

        <!-- Main Content -->
        @yield('content')        <!-- start wpo-site-footer -->
        @include('partials.footer')
        <!-- end wpo-site-footer -->

        <!-- WhatsApp Floating Button -->
        <a href="https://wa.me/62xxxxxxxxxxx?text=Halo%20Budaak%20Korporaat%2C%20saya%20ingin%20konsultasi%20project."
           class="whatsapp-float"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat via WhatsApp">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>

    </div>
    <!-- end of page-wrapper -->

    <!-- All JavaScript files -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-plugin-collection.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-scroll-smoother.js') }}"></script>
    <script src="{{ asset('assets/js/SmoothScroll.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-scroll-trigger.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-split-text.js') }}"></script>
    <script src="{{ asset('assets/js/simpleParallax.js') }}"></script>    <script src="{{ asset('assets/js/script.js') }}"></script>    <script src="{{ asset('assets/js/gsap-script.js') }}"></script>
    @stack('scripts')
</body>
</html>
