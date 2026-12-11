{{-- Garo Estate Top Header Bar --}}
<div class="header-connect">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 col-sm-8 col-12">
                <div class="header-half header-call">
                    <p class="mb-0">
                        <span><i class="pe-7s-map-marker"></i> Neighbourhood Share &amp; Alerts</span>
                        <span><i class="pe-7s-mail"></i> hello@neighborhub.test</span>
                    </p>
                </div>
            </div>
            <div class="col-md-5 col-sm-4 col-12 text-md-end">
                <div class="header-half header-social">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="{{ route('items.index') }}" title="Share &amp; Borrow"><i class="fa fa-cubes"></i></a></li>
                        <li class="list-inline-item"><a href="{{ route('alerts.index') }}" title="Community Alerts"><i class="fa fa-bullhorn"></i></a></li>
                        <li class="list-inline-item"><a href="{{ route('posts.index') }}" title="Community Posts"><i class="fa fa-comments"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End top header --}}

<nav class="navbar navbar-expand-lg navbar-light navbar-default nh-garo-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <i class="bi bi-houses-fill text-primary me-2 fs-3"></i>
            <span>Neighbor<strong>Hub</strong></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navigation">
            <ul class="main-nav navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">Share &amp; Borrow</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('alerts.*') ? 'active' : '' }}" href="{{ route('alerts.index') }}">Alerts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}" href="{{ route('posts.index') }}">Community</a>
                </li>
            </ul>

            <div class="d-flex align-items-center ms-lg-3 gap-2 mt-2 mt-lg-0">
                @guest
                    <a class="navbar-btn nav-button login text-decoration-none" href="{{ route('login') }}">Login</a>
                    <a class="navbar-btn nav-button text-decoration-none" href="{{ route('register') }}">Join now</a>
                @else
                    <a class="navbar-btn nav-button text-decoration-none d-none d-xl-inline-block" href="{{ route('items.create') }}">Share Item</a>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-dark fw-semibold text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ auth()->user()->avatar_url }}" class="nh-avatar me-2" style="width:30px;height:30px" alt="">
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">My profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('borrow.index') }}">Borrow requests</a></li>
                            @if (auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
