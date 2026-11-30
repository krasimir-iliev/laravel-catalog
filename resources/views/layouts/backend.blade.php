<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title -->
    <title>@yield('title', config('app.name', 'Laravel'))</title>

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
    <div id="backend" class="d-flex flex-column position-absolute inset-0">
        <nav class="navbar navbar-expand-sm navbar-dark bg-dark border-bottom shadow-sm">
            <div class="container-fluid px-0">
                <a href="{{ route('frontend.home') }}" class="navbar-brand">
                    {{ config('app.name', 'Laravel') }}
                </a>

                <div class="d-flex order-0 order-sm-1">
                    <button type="button" class="navbar-toggler button_hamburger_htx rounded-0" data-toggle="collapse" data-target="#navbarContent" aria-expanded="false">
                        <span></span>
                    </button>

                    <button type="button" class="navbar-toggler button_hamburger_htra rounded-0 d-block d-md-none ml-2" data-toggle="collapse" data-target="#sideNavbarContent" aria-expanded="false">
                        <span></span>
                    </button>
                </div>

                <div id="navbarContent" class="collapse navbar-collapse" data-parent="#backend">
                    <hr class="border-secondary mt-2 mb-0 d-sm-none">

                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown">
                            <a href="#" id="navbarDropdown" class="nav-link dropdown-toggle pr-0" role="button" data-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <a href="{{ route('frontend.home') }}" class="dropdown-item">
                                    <i class="fas fa-home fa-fw text-left mr-1"></i>
                                    {{ __('Home') }}
                                </a>

                                <a href="{{ route('backend.profile.show') }}" @class(['dropdown-item', 'active' => request()->routeIs('backend.profile.show')])>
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
                    </ul>
                </div>
            </div>
        </nav>

        <div class="flex-grow-1 position-relative">
            <div class="d-flex flex-row-reverse flex-md-row position-absolute inset-0">
                <div class="d-flex flex-shrink-0 navbar-expand-md">
                    <div id="sideNavbarContent" class="collapse navbar-collapse width flex-fill bg-white shadow-sm" data-parent="#backend">
                        <nav id="backend-side-navbar">
                            <div class="input-group border-bottom has-clear p-3">
                                <input type="text" class="form-control searchbar" data-target="#backend-side-nav-group" placeholder="{{ __('Search in menu...') }}">

                                <div class="input-group-append">
                                    <button type="button" class="btn btn-clear">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <div id="backend-side-nav-group" class="flex-grow-1 overflow-auto">
                                <ul class="nav flex-column">
                                    <!-- Google Analytics -->
                                    <li class="nav-item">
                                        @php
                                            $isOpenCollapseGoogleAnalytics = request()->routeIs('backend.google-analytics.*');
                                        @endphp
                                        <a href="#collapseGoogleAnalytics" class="nav-link d-flex align-items-center {{ $isOpenCollapseGoogleAnalytics ? 'default-expanded' : 'collapsed' }}" data-toggle="collapse" aria-expanded="{{ $isOpenCollapseGoogleAnalytics ? 'true' : 'false' }}">
                                            <i class="fas fa-chart-simple fa-fw text-left mr-1"></i>
                                            {{ __('Google Analytics') }}
                                            <i class="plus-minus-rotate flex-shrink-0 ml-auto collapsed"></i>
                                        </a>

                                        <div id="collapseGoogleAnalytics" @class(['collapse', 'show' => $isOpenCollapseGoogleAnalytics])>
                                            <ul class="nav flex-column">
                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.overview') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.overview')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Overview') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.urls') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.urls')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('URLs') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.locations') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.locations')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Locations') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.languages') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.languages')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Languages') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.browsers') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.browsers')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Browsers') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.operating-systems') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.operating-systems')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Operating Systems') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.google-analytics.device-categories') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.google-analytics.device-categories')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Device Categories') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <!-- Catalog -->
                                    <li class="nav-item">
                                        @php
                                            $isOpenCollapseCatalog = request()->routeIs([
                                                'backend.products.*',
                                                'backend.categories.*',
                                                'backend.models.*',
                                                'backend.brands.*',
                                            ]);
                                        @endphp
                                        <a href="#collapseCatalog" class="nav-link d-flex align-items-center {{ $isOpenCollapseCatalog ? 'default-expanded' : 'collapsed' }}" data-toggle="collapse" aria-expanded="{{ $isOpenCollapseCatalog ? 'true' : 'false' }}">
                                            <i class="fas fa-layer-group fa-fw text-left mr-1"></i>
                                            {{ __('Catalog') }}
                                            <i class="plus-minus-rotate flex-shrink-0 ml-auto collapsed"></i>
                                        </a>

                                        <div id="collapseCatalog" @class(['collapse', 'show' => $isOpenCollapseCatalog])>
                                            <ul class="nav flex-column">
                                                <li class="nav-item">
                                                    <a href="{{ route('backend.products.index') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.products.*')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Products') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.categories.index') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.categories.*')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Categories') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.models.index') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.models.*')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Models') }}
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a href="{{ route('backend.brands.index') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.brands.*')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Brands') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <!-- System -->
                                    <li class="nav-item">
                                        @php
                                            $isOpenCollapseSystem = request()->routeIs('backend.users.*');
                                        @endphp
                                        <a href="#collapseSystem" class="nav-link d-flex align-items-center {{ $isOpenCollapseSystem ? 'default-expanded' : 'collapsed' }}" data-toggle="collapse" aria-expanded="{{ $isOpenCollapseSystem ? 'true' : 'false' }}">
                                            <i class="fas fa-gear fa-fw text-left mr-1"></i>
                                            {{ __('System') }}
                                            <i class="plus-minus-rotate flex-shrink-0 ml-auto collapsed"></i>
                                        </a>

                                        <div id="collapseSystem" @class(['collapse', 'show' => $isOpenCollapseSystem])>
                                            <ul class="nav flex-column">
                                                <li class="nav-item">
                                                    <a href="{{ route('backend.users.index') }}" @class(['nav-link', 'd-flex', 'align-items-center', 'pl-3', 'active' => request()->routeIs('backend.users.*')])>
                                                        <i class="fa-fw text-left mr-1"></i>
                                                        {{ __('Users') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>

                <main class="flex-md-shrink-1 flex-shrink-0 w-100 overflow-auto pt-3">
                    <div class="container-fluid mb-3">
                        @yield('content')
                    </div>

                    @stack('scripts')
                </main>
            </div>
        </div>
    </div>

    @if($message = session('status') ?? session('success'))
    <script type="module">
        Swal.fire({
            icon: 'success',
            text: @json($message),
            confirmButtonText: @json(__('Close')),
            buttonsStyling: false,
            customClass: {
                confirmButton: 'swal2-styled btn btn-primary m-1',
            },
        });
    </script>
    @endif
</body>
</html>
