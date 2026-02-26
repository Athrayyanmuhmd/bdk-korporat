@php
    $headerStyle = $headerStyle ?? 'wpo-site-header-s4';
    $logoFile = ($headerStyle === '') ? 'logo.svg' : 'logo-2.svg';
@endphp
<!-- Start header -->
<header id="header">
    <div class="wpo-site-header {{ $headerStyle }}">
        <nav class="navigation navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-3 col-3 d-lg-none dl-block">
                        <div class="mobail-menu">
                            <button type="button" class="navbar-toggler open-btn">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar first-angle"></span>
                                <span class="icon-bar middle-angle"></span>
                                <span class="icon-bar last-angle"></span>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-5 col-6">
                        <div class="navbar-header">
                            <a class="navbar-brand" href="{{ route('home') }}">
                                <img src="{{ asset('assets/images/' . $logoFile) }}" alt="Budaak Korporaat">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-1 col-1">
                        <div id="navbar" class="collapse navbar-collapse navigation-holder">
                            <button class="menu-close"><i class="ti-close"></i></button>                            <ul class="nav navbar-nav mb-2 mb-lg-0">
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a href="{{ route('home') }}">Beranda <i class="ti-arrow-top-right"></i></a>
                                </li>
                                <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                                    <a href="{{ route('about') }}">Tentang <i class="ti-arrow-top-right"></i></a>
                                </li>
                                <li class="{{ request()->routeIs('service*') ? 'active' : '' }}">
                                    <a href="{{ route('service') }}">Layanan <i class="ti-arrow-top-right"></i></a>
                                </li>
                                <li class="{{ request()->routeIs('project*') ? 'active' : '' }}">
                                    <a href="{{ route('project') }}">Portfolio <i class="ti-arrow-top-right"></i></a>
                                </li>
                                <li class="{{ request()->routeIs('blog*') ? 'active' : '' }}">
                                    <a href="{{ route('blog') }}">Blog <i class="ti-arrow-top-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-2">
                        <div class="header-right">
                            <div class="close-form">
                                <a class="theme-btn" href="{{ route('contact') }}">
                                    <span>Contact us</span>
                                    <i class="ti-arrow-top-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>
