<footer class="nh-footer py-4 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between">
        <div><strong class="text-white">NeighborHub</strong><br>Share, alert and connect with the people next door.</div>
        <div class="mt-3 mt-md-0">
            <a class="text-white-50 me-3" href="{{ route('items.index') }}">Share &amp; Borrow</a>
            <a class="text-white-50 me-3" href="{{ route('alerts.index') }}">Alerts</a>
            <a class="text-white-50" href="{{ route('posts.index') }}">Community</a>
            <div class="small mt-2">&copy; {{ date('Y') }} NeighborHub &middot; Laravel Final Project</div>
        </div>
    </div>
</footer>
