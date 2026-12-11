<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NeighborHub') | NeighborHub</title>

    {{-- Fonts + Bootstrap 5.3.3 + Bootstrap Icons (keeps all NeighborHub forms/pagination/modals intact) --}}
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Garo Estate template custom CSS (loaded on top of Bootstrap 5) --}}
    <link rel="stylesheet" href="{{ asset('garo/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/fontello.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/fonts/icon-7-stroke/css/pe-icon-7-stroke.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/fonts/icon-7-stroke/css/helper.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/animate.css') }}" media="screen">
    <link rel="stylesheet" href="{{ asset('garo/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/owl.theme.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/owl.transitions.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('garo/css/garo-bs5.css') }}">

    {{-- Shared NeighborHub colour palette --}}
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    @include('partials.navbar')

    @hasSection('full-width')
        <main class="flex-grow-1">
            @if (session('success') || session('error'))
                <div class="container pt-3">
                    @include('partials.flash')
                </div>
            @endif
            @yield('content')
        </main>
    @else
        <div class="page-head">
            <div class="container">
                <div class="row">
                    <div class="page-head-content">
                        <h1 class="page-title">@yield('title', 'NeighborHub')</h1>
                    </div>
                </div>
            </div>
        </div>

        <main class="container py-4 flex-grow-1">
            @include('partials.flash')
            @yield('content')
        </main>
    @endif

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('garo/js/jquery-1.10.2.min.js') }}"></script>
    <script src="{{ asset('garo/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('garo/js/wow.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
