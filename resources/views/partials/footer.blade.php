<!-- Start footer -->
<footer class="footer-section section-padding pb-0">
    <div class="footer-topbar">
        <div class="container">
            <div class="wraper splittext-line">
                <h2>Mari <span>Berkarya</span></h2>
                <div class="topbar-button">
                    <div>
                        <a href="{{ route('contact') }}" class="theme-btn">
                            <span class="rolling-text">Hubungi Kami</span>
                            <i class="ti-arrow-top-right"></i>
                        </a>
                    </div>
                    <div>
                        <h2>Bersama!</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="footer">
            <div class="item fade_bottom">
                <h2 class="title">Layanan</h2>
                <ul>
                    <li><a href="{{ route('service.single') }}">Grafik Desainer</a></li>
                    <li><a href="{{ route('service.single') }}">Motion Grafik</a></li>
                    <li><a href="{{ route('service.single') }}">Produksi Video</a></li>
                    <li><a href="{{ route('service.single') }}">Live Streaming</a></li>
                    <li><a href="{{ route('service.single') }}">Videografer & Fotografer</a></li>
                </ul>                <div class="shape">
                    <img src="{{ asset('assets/images/stert.svg') }}" alt="Dekorasi bintang">
                </div>
            </div>
            <div class="item fade_bottom">
                <h2 class="title">Informasi</h2>
                <ul>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('project') }}">Portfolio</a></li>
                    <li><a href="{{ route('service') }}">Layanan Kami</a></li>
                    <li><a href="{{ route('blog') }}">Blog & Artikel</a></li>
                    <li><a href="{{ route('contact') }}">Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="item widget-contact fade_bottom">
                <h2 class="title">HUBUNGI KAMI</h2>
                <h3>Banda Aceh, Indonesia</h3>
                <h4>hello@budaakkorporaat.com</h4>
                <ul class="widget-social">
                    <li><a href="#"><i class="ti-facebook"></i></a></li>
                    <li><a href="#"><i class="ti-twitter-alt"></i></a></li>
                    <li><a href="#"><i class="ti-instagram"></i></a></li>
                    <li><a href="#"><i class="ti-linkedin"></i></a></li>
                    <li><a href="#"><i class="ti-pinterest"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-lower fade_bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-2 col-12">
                    <a href="{{ route('home') }}" class="logo">
                        <img src="{{ asset('assets/images/logo.svg') }}" alt="">
                    </a>
                </div>
                <div class="col-lg-10 col-md-10 col-12">
                    <div class="footer-nav-list">
                        <ul>
                            <li><a href="{{ route('home') }}">Beranda <i class="ti-arrow-top-right"></i></a></li>
                            <li><a href="{{ route('about') }}">Tentang <i class="ti-arrow-top-right"></i></a></li>
                            <li><a href="{{ route('service') }}">Layanan <i class="ti-arrow-top-right"></i></a></li>
                            <li><a href="{{ route('project') }}">Portfolio <i class="ti-arrow-top-right"></i></a></li>
                            <li><a href="{{ route('blog') }}">Blog <i class="ti-arrow-top-right"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
