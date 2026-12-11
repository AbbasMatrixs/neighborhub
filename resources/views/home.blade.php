@extends('layouts.app')
@section('title', 'Home')
@section('full-width', true)

@section('content')
{{-- Garo Estate Hero Slider + NeighborHub Items Search Panel --}}
<div class="slider-area nh-slider-area">
    <div class="slider">
        <div id="bg-slider" class="owl-carousel owl-theme">
            <div class="item"><img src="{{ asset('garo/img/slide1/slider-image-1.jpg') }}" alt="Neighbourhood street"></div>
            <div class="item"><img src="{{ asset('garo/img/slide1/slider-image-2.jpg') }}" alt="Community homes"></div>
            <div class="item"><img src="{{ asset('garo/img/slide1/slider-image-4.jpg') }}" alt="Local neighbourhood"></div>
        </div>
    </div>

    <div class="slider-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1 col-12">
                    <h2>Your neighbourhood, one place</h2>
                    <p>Borrow tools and gear from neighbours, report local utility outages, and help each other out.</p>

                    <div class="search-form wow pulse" data-wow-delay="0.4s">
                        <form action="{{ route('items.index') }}" method="GET" class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search drill, ladder, book...">
                            </div>
                            <div class="col-md-3">
                                <select name="category" class="form-select">
                                    <option value="">All categories</option>
                                    @foreach (\App\Models\Category::orderBy('name')->get() as $category)
                                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="area" list="areas" value="{{ request('area') }}" class="form-control" placeholder="Area / Society">
                                @include('partials.areas')
                            </div>
                            <div class="col-md-2 d-grid">
                                <button class="btn search-btn" type="submit"><i class="fa fa-search me-1"></i> Search</button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('items.index') }}" class="btn btn-warning btn-sm fw-semibold">Browse items</a>
                        <a href="{{ route('alerts.index') }}" class="btn btn-outline-light btn-sm">View alerts</a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Create account</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Latest Shared Items (replaces Garo Estate "Top submitted property") --}}
<div class="content-area home-area-1 recent-property" style="background-color: #FCFCFC; padding-bottom: 55px;">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1 col-12 text-center page-title">
                <h2>Latest shared items</h2>
                <p>Lend tools, books, kitchen gear and camping equipment to neighbours instead of buying new.</p>
            </div>
        </div>

        <div class="row g-4 proerty-th">
            @forelse ($items as $item)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box-two proerty-item h-100 d-flex flex-column">
                        <div class="item-thumb">
                            <a href="{{ route('items.show', $item) }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            </a>
                        </div>
                        <div class="item-entry overflow d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-primary">{{ $item->category->name ?? 'Item' }}</span>
                                @if ($item->is_available)
                                    <span class="badge text-bg-success">Available</span>
                                @else
                                    <span class="badge text-bg-secondary">Lent out</span>
                                @endif
                            </div>
                            <h5><a href="{{ route('items.show', $item) }}" class="text-decoration-none">{{ $item->title }}</a></h5>
                            <div class="dot-hr"></div>
                            <div class="mt-auto d-flex justify-content-between align-items-center small">
                                <span class="text-muted"><i class="bi bi-geo-alt"></i> {{ $item->area }}</span>
                                <span class="proerty-price">{{ ucfirst($item->condition) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted text-center">No items yet.</p>
                </div>
            @endforelse

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box-tree more-proerty text-center h-100">
                    <div class="item-tree-icon">
                        <i class="fa fa-th"></i>
                    </div>
                    <div class="more-entry overflow">
                        <h5><a href="{{ route('items.index') }}" class="text-decoration-none">Can't decide?</a></h5>
                        <h5 class="tree-sub-ttl">Browse all shared items</h5>
                        <a href="{{ route('items.index') }}" class="btn border-btn more-black text-decoration-none">All items</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="box-tree more-proerty text-center h-100">
                    <div class="item-tree-icon">
                        <i class="fa fa-plus-square-o"></i>
                    </div>
                    <div class="more-entry overflow">
                        @auth
                            <h5><a href="{{ route('items.create') }}" class="text-decoration-none">Share gear</a></h5>
                            <h5 class="tree-sub-ttl">List an item for neighbours</h5>
                            <a href="{{ route('items.create') }}" class="btn border-btn more-black text-decoration-none">List an item</a>
                        @else
                            <h5><a href="{{ route('register') }}" class="text-decoration-none">Join neighbours</a></h5>
                            <h5 class="tree-sub-ttl">Create a free account</h5>
                            <a href="{{ route('register') }}" class="btn border-btn more-black text-decoration-none">Join now</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Garo Welcome Area adapted for NeighborHub's 3 modules --}}
<div class="Welcome-area">
    <div class="container">
        <div class="row Welcome-entry align-items-center">
            <div class="col-md-5 offset-md-1 col-12">
                <div class="welcome_text wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="text-center page-title pt-0">
                        <h2>Neighbor<br>Hub</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="welcome_services wow fadeInRight" data-wow-delay="0.2s">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ route('items.index') }}" class="welcome-estate">
                                <div class="welcome-icon">
                                    <i class="pe-7s-box2 pe-4x"></i>
                                </div>
                                <h3>Share &amp; Borrow</h3>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('alerts.index') }}" class="welcome-estate">
                                <div class="welcome-icon">
                                    <i class="pe-7s-attention pe-4x"></i>
                                </div>
                                <h3>Community Alerts</h3>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('posts.index') }}" class="welcome-estate">
                                <div class="welcome-icon">
                                    <i class="pe-7s-chat pe-4x"></i>
                                </div>
                                <h3>Community Posts</h3>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ auth()->check() ? route('borrow.index') : route('register') }}" class="welcome-estate">
                                <div class="welcome-icon">
                                    <i class="pe-7s-repeat pe-4x"></i>
                                </div>
                                <h3>{{ auth()->check() ? 'Borrow Requests' : 'Join Free' }}</h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Active Alerts & Latest Community Posts --}}
<div class="testimonial-area recent-property" style="background-color: #FCFCFC; padding: 55px 0;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0 text-uppercase fw-semibold">Active alerts</h4>
                    <a href="{{ route('alerts.index') }}" class="btn btn-outline-primary btn-sm">View all alerts</a>
                </div>
                @forelse ($alerts as $alert)
                    <x-alert-card :alert="$alert" />
                @empty
                    <p class="text-muted">All quiet.</p>
                @endforelse
            </div>

            <div class="col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0 text-uppercase fw-semibold">Latest posts</h4>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-sm">View all posts</a>
                </div>
                @forelse ($posts as $post)
                    <x-post-card :post="$post" />
                @empty
                    <p class="text-muted">No posts yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Garo Count Area with live NeighborHub stats --}}
<div class="count-area">
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1 col-12 text-center page-title">
                <h2>Trusted by neighbours</h2>
            </div>
        </div>
        <div class="row percent-blocks">
            <div class="col-sm-3 col-6 mb-4 mb-sm-0">
                <div class="count-item">
                    <div class="count-item-circle">
                        <span class="pe-7s-users"></span>
                    </div>
                    <div class="chart">
                        <h2 class="percent">{{ \App\Models\User::count() }}</h2>
                        <h5>Neighbours</h5>
                    </div>
                </div>
            </div>
            <div class="col-sm-3 col-6 mb-4 mb-sm-0">
                <div class="count-item">
                    <div class="count-item-circle">
                        <span class="pe-7s-box2"></span>
                    </div>
                    <div class="chart">
                        <h2 class="percent">{{ \App\Models\Item::count() }}</h2>
                        <h5>Items shared</h5>
                    </div>
                </div>
            </div>
            <div class="col-sm-3 col-6">
                <div class="count-item">
                    <div class="count-item-circle">
                        <span class="pe-7s-bell"></span>
                    </div>
                    <div class="chart">
                        <h2 class="percent">{{ \App\Models\Alert::where('status', 'active')->count() }}</h2>
                        <h5>Active alerts</h5>
                    </div>
                </div>
            </div>
            <div class="col-sm-3 col-6">
                <div class="count-item">
                    <div class="count-item-circle">
                        <span class="pe-7s-comment"></span>
                    </div>
                    <div class="chart">
                        <h2 class="percent">{{ \App\Models\Post::count() }}</h2>
                        <h5>Community posts</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Garo Call-to-Action Area --}}
<div class="boy-sale-area">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-12">
                <a href="{{ route('items.index') }}" class="text-decoration-none d-block">
                    <div class="asks-first">
                        <div class="asks-first-circle">
                            <span class="fa fa-search"></span>
                        </div>
                        <div class="asks-first-info">
                            <h2>Need to borrow an item?</h2>
                            <p>Search tools, kitchen appliances, books and gear shared by neighbours nearby.</p>
                        </div>
                        <div class="asks-first-arrow">
                            <span class="fa fa-angle-right"></span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-12">
                <a href="{{ auth()->check() ? route('alerts.create') : route('register') }}" class="text-decoration-none d-block">
                    <div class="asks-first">
                        <div class="asks-first-circle">
                            <span class="fa fa-bullhorn"></span>
                        </div>
                        <div class="asks-first-info">
                            <h2>{{ auth()->check() ? 'Report a local alert?' : 'Want to join NeighborHub?' }}</h2>
                            <p>{{ auth()->check() ? 'Warn your area about power, water, gas or road disruptions in seconds.' : 'Create your free neighbour account to borrow items, confirm alerts and post.' }}</p>
                        </div>
                        <div class="asks-first-arrow">
                            <span class="fa fa-angle-right"></span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        if ($.fn.owlCarousel) {
            $("#bg-slider").owlCarousel({
                navigation: false,
                slideSpeed: 300,
                autoPlay: 5000,
                paginationSpeed: 400,
                singleItem: true,
                mouseDrag: false,
                transitionStyle: "fade"
            });
        }
        if (typeof WOW === 'function') {
            new WOW().init();
        }
    });
</script>
@endpush
