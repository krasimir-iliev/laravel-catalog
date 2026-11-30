<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @if($googleAnalyticsTrackingID = config('app.google_analytics_tracking_id'))
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleAnalyticsTrackingID }}"></script>
    <script type="module">
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $googleAnalyticsTrackingID }}');
    </script>
    @endif
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary Meta Tags -->
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <meta name="title" content="@yield('title', config('app.name', 'Laravel'))">
    <meta name="description" content="@yield('description', config('app.description', 'Description'))">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="@yield('title', config('app.name', 'Laravel'))">
    <meta property="og:description" content="@yield('description', config('app.description', 'Description'))">
    @hasSection('image')<meta property="og:image" content="@yield('image')">
    @endif<meta property="og:url" content="@yield('url', url()->current())">
    <meta property="og:type" content="website">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('url', url()->current())">

    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Styles / Scripts -->
    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js',
    ])

    <!-- Custom Styles -->
    @stack('styles')
</head>
<body>
    <div id="frontend" class="d-flex flex-column position-absolute position-static-xl inset-0">
        <nav class="navbar navbar-expand-sm navbar-dark bg-dark border-bottom shadow-sm px-sm-0">
            <div class="container-xl">
                <a href="{{ route('frontend.home') }}" class="navbar-brand">
                    {{ config('app.name', 'Laravel') }}
                </a>

                <div class="d-flex order-0 order-sm-1">
                    <button type="button" class="navbar-toggler button_hamburger_htx rounded-0" data-toggle="collapse" data-target="#navbarContent" aria-expanded="false">
                        <span></span>
                    </button>

                    <button type="button" class="navbar-toggler button_hamburger_htra rounded-0 d-block d-xl-none ml-2" data-toggle="collapse" data-target="#sideNavbarContent" aria-expanded="false">
                        <span></span>
                    </button>
                </div>

                <div id="navbarContent" class="collapse navbar-collapse" data-parent="#frontend">
                    <hr class="border-secondary mt-2 mb-0 d-sm-none">

                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if(Route::has('login'))
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if(Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="nav-link">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                                    {{ auth()->user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{ route('backend.google-analytics.overview') }}" class="dropdown-item">
                                        <i class="fas fa-chart-simple fa-fw text-left mr-1"></i>
                                        {{ __('Google Analytics') }}
                                    </a>

                                    <a href="{{ route('backend.products.index') }}" class="dropdown-item">
                                        <i class="fas fa-layer-group fa-fw text-left mr-1"></i>
                                        {{ __('Catalog') }}
                                    </a>

                                    <a href="{{ route('backend.profile.show') }}" class="dropdown-item">
                                        <i class="fas fa-user fa-fw text-left mr-1"></i>
                                        {{ __('Profile') }}
                                    </a>

                                    <hr class="dropdown-divider">

                                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                                        <i class="fas fa-power-off fa-fw text-left mr-1"></i>
                                        {{ __('Logout') }}
                                    </a>

                                    <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-xl px-0 flex-grow-1 position-relative">
            <div class="d-flex flex-row-reverse flex-xl-row position-absolute position-static-xl inset-0">
                <div class="d-flex flex-shrink-0 navbar-expand-xl">
                    <div id="sideNavbarContent" class="collapse navbar-collapse align-items-start width flex-fill bg-white bg-none-xl shadow-sm shadow-sm-none-xl" data-parent="#frontend">
                        <div id="frontend-side-navbar" class="flex-grow-1 overflow-auto overflow-visible-xl">
                            <div id="frontend-side-nav-accordion" class="accordion pl-xl-3 py-xl-3">
                                <!-- Brands -->
                                <div class="card shadow-sm">
                                    <div class="card-header d-flex align-items-center bg-transparent border-transparent" role="button" data-toggle="collapse" data-target="#collapseBrands" aria-expanded="{{ $collapseBrandsExpanded ? 'true' : 'false' }}">
                                        <div class="card-title mb-0">{{ __('Brands') }}</div>

                                        <i class="plus-minus-rotate flex-shrink-0 ml-auto collapsed"></i>
                                    </div>

                                    <div id="collapseBrands" @class(['list-group', 'list-group-flush', 'border-top', 'border-transparent', 'collapse', 'show' => $collapseBrandsExpanded]) data-parent="#frontend-side-nav-accordion">
                                        @foreach($brands as $single)
                                            <a href="{{ route('frontend.brand.category', ['brand' => $single->slug]) }}" class="list-group-item list-group-item-action">
                                                {{ $single->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Categories -->
                                <div class="card shadow-sm">
                                    <div class="card-header d-flex align-items-center bg-transparent border-transparent" role="button" data-toggle="collapse" data-target="#collapseCategories" aria-expanded="{{ $collapseCategoriesExpanded ? 'true' : 'false' }}">
                                        <div class="card-title mb-0">{{ __('Categories') }}</div>

                                        <i class="plus-minus-rotate flex-shrink-0 ml-auto collapsed"></i>
                                    </div>

                                    <div id="collapseCategories" @class(['list-group', 'list-group-flush', 'border-top', 'border-transparent', 'collapse', 'show' => $collapseCategoriesExpanded]) data-parent="#frontend-side-nav-accordion">
                                        @foreach($categories as $single)
                                            <a href="{{ route('frontend.category', ['path' => $single->slug]) }}" class="list-group-item list-group-item-action">
                                                {{ $single->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <main class="flex-xl-shrink-1 flex-shrink-0 w-100 overflow-auto overflow-visible-xl pt-3">
                    <div class="container-fluid mb-3">
                        @yield('content')
                    </div>

                    @stack('scripts')
                </main>
            </div>
        </div>
    </div>
</body>
</html>
