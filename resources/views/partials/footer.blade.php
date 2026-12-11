{{-- Garo Estate Footer Area --}}
<footer class="footer-area mt-auto">
    <div class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="single-footer">
                        <h4>About NeighborHub</h4>
                        <div class="footer-title-line"></div>
                        <p>Share tools, books and gear with people next door, report local utility alerts, and stay connected with your neighbourhood.</p>
                        <ul class="footer-adress">
                            <li><i class="pe-7s-map-marker strong"></i> Local Neighbourhood Network</li>
                            <li><i class="pe-7s-mail strong"></i> hello@neighborhub.test</li>
                            <li><i class="pe-7s-users strong"></i> Verified Neighbours &amp; Blocks</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="single-footer">
                        <h4>Quick links</h4>
                        <div class="footer-title-line"></div>
                        <ul class="footer-menu">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('items.index') }}">Share &amp; Borrow</a></li>
                            <li><a href="{{ route('alerts.index') }}">Community Alerts</a></li>
                            <li><a href="{{ route('posts.index') }}">Community Posts</a></li>
                            @auth
                                <li><a href="{{ route('borrow.index') }}">Borrow Requests</a></li>
                                <li><a href="{{ route('profile.edit') }}">My Profile</a></li>
                            @else
                                <li><a href="{{ route('login') }}">Login</a></li>
                                <li><a href="{{ route('register') }}">Join NeighborHub</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="single-footer">
                        <h4>What you can do</h4>
                        <div class="footer-title-line"></div>
                        <ul class="footer-blog">
                            <li>
                                <div class="blg-thumb">
                                    <a href="{{ route('items.index') }}">
                                        <img src="{{ asset('garo/img/demo/small-property-1.jpg') }}" alt="Share &amp; Borrow">
                                    </a>
                                    <span class="blg-date">Share</span>
                                </div>
                                <div class="blg-entry">
                                    <h6><a href="{{ route('items.index') }}">Borrow Nearby Items</a></h6>
                                    <p class="mb-0">Lend tools, kitchenware &amp; gear locally.</p>
                                </div>
                            </li>
                            <li>
                                <div class="blg-thumb">
                                    <a href="{{ route('alerts.index') }}">
                                        <img src="{{ asset('garo/img/demo/small-property-2.jpg') }}" alt="Community Alerts">
                                    </a>
                                    <span class="blg-date">Alerts</span>
                                </div>
                                <div class="blg-entry">
                                    <h6><a href="{{ route('alerts.index') }}">Live Utility Alerts</a></h6>
                                    <p class="mb-0">Tap "Same here" on power or water issues.</p>
                                </div>
                            </li>
                            <li>
                                <div class="blg-thumb">
                                    <a href="{{ route('posts.index') }}">
                                        <img src="{{ asset('garo/img/demo/small-property-3.jpg') }}" alt="Community Posts">
                                    </a>
                                    <span class="blg-date">Board</span>
                                </div>
                                <div class="blg-entry">
                                    <h6><a href="{{ route('posts.index') }}">Community Board</a></h6>
                                    <p class="mb-0">Recommendations, help &amp; lost and found.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="single-footer news-letter">
                        <h4>Get started</h4>
                        <div class="footer-title-line"></div>
                        <p>Have a spare ladder or saw an outage on your street? Join neighbours in your area today.</p>

                        <div class="d-grid gap-2 mb-3">
                            @auth
                                <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">List an Item</a>
                                <a href="{{ route('alerts.create') }}" class="btn btn-outline-primary btn-sm">Report an Alert</a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Create Free Account</a>
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Sign In</a>
                            @endauth
                        </div>

                        <div class="social">
                            <ul>
                                <li><a href="{{ route('items.index') }}" title="Items"><i class="fa fa-cubes"></i></a></li>
                                <li><a href="{{ route('alerts.index') }}" title="Alerts"><i class="fa fa-exclamation-triangle"></i></a></li>
                                <li><a href="{{ route('posts.index') }}" title="Posts"><i class="fa fa-comments"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-copy">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <span>&copy; {{ date('Y') }} <strong>NeighborHub</strong> &middot; Share, alert and connect with the people next door.</span>
                <div class="bottom-menu">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('items.index') }}">Items</a></li>
                        <li><a href="{{ route('alerts.index') }}">Alerts</a></li>
                        <li><a href="{{ route('posts.index') }}">Community</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
