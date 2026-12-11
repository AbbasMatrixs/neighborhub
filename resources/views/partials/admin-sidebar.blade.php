<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link"><span class="brand-text fw-semibold">NeighborHub</span></a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" role="menu">
                @php
                    $links = [
                        ['admin.dashboard',  'Dashboard',  'bi-speedometer2', 'admin.dashboard'],
                        ['admin.categories.index', 'Categories', 'bi-tags', 'admin.categories.*'],
                        ['admin.users.index',  'Users',  'bi-people', 'admin.users.*'],
                        ['admin.items.index',  'Items',  'bi-box-seam', 'admin.items.*'],
                        ['admin.alerts.index', 'Alerts', 'bi-exclamation-triangle', 'admin.alerts.*'],
                        ['admin.posts.index',  'Posts',  'bi-chat-square-text', 'admin.posts.*'],
                    ];
                @endphp
                @foreach ($links as [$route, $label, $icon, $pattern])
                    <li class="nav-item">
                        <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                            <i class="nav-icon bi {{ $icon }}"></i><p>{{ $label }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
