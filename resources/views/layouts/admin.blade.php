<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | NeighborHub Admin</title>

    {{-- AdminLTE 4 (Bootstrap 5 based) from CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    {{-- Top bar --}}
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('home') }}" class="nav-link">View website</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item d-flex align-items-center me-3">
                    <img src="{{ auth()->user()->avatar_url }}" class="nh-avatar me-2" alt="">
                    <span>{{ auth()->user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-outline-secondary mt-1">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    @include('partials.admin-sidebar')

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid"><h3 class="mb-0">@yield('title', 'Dashboard')</h3></div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                @include('partials.flash')
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer"><strong>NeighborHub</strong> Admin Panel &middot; Laravel Final Project</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>
</body>
</html>
