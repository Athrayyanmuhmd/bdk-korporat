@extends('layouts.app')

@section('title', 'Layanan Kami')
@section('meta_description', 'Layanan kreatif Budaak Korporaat: Grafik Desain, Motion Grafik, Produksi Video, Live Streaming, Videografer & Fotografer profesional di Banda Aceh.')

@section('content')

    <!-- Start service s3 -->
    <section class="service-section-s3 section-padding">
        <div class="container">
            <div class="title">
                <h3>Kami hadir untuk <span>brand Anda —</span></h3>
                <a href="{{ route('contact') }}" class="theme-btn">
                    <span class="rolling-text">Hubungi Kami</span>
                    <i class="ti-arrow-top-right"></i>
                </a>
            </div>
            <div class="row scroll-text-animation" data-animation="fade_from_bottom">
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="service-card-s3">
                        <span class="num">01.</span>
                        <div class="icon"><img src="{{ asset('assets/images/service/icon-1.svg') }}" alt=""></div>
                        <h2><a href="{{ route('service.single') }}">Grafik Desainer</a></h2>
                        <p>Feed sosial media, banner, UI/UX, dan kebutuhan visual lainnya untuk brand Anda</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="service-card-s3">
                        <span class="num">02.</span>
                        <div class="icon"><img src="{{ asset('assets/images/service/icon-1.svg') }}" alt=""></div>
                        <h2><a href="{{ route('service.single') }}">Motion Grafik</a></h2>
                        <p>Simbolis acara, videotron, iklan, twibbon motion, dan animasi yang memukau</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="service-card-s3">
                        <span class="num">03.</span>
                        <div class="icon"><img src="{{ asset('assets/images/service/icon-1.svg') }}" alt=""></div>
                        <h2><a href="{{ route('service.single') }}">Produksi Video</a></h2>
                        <p>Live streaming, videografer, fotografer, dan video editor untuk kebutuhan Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start service list -->
    <section class="service-section-s2 section-padding">
        <div class="container">
            <div class="title">
                <h2 class="poort-text poort-in-right">Layanan Kami</h2>
                <div class="title-bottom">
                    <h3 class="poort-text poort-in-right">Jelajahi Layanan</h3>
                    <a href="{{ route('about') }}"> <span class="rolling-text">Tentang Kami</span>
                        <i class="ti-arrow-top-right"></i></a>
                </div>
            </div>
            <div class="row g-0">
                <div class="col-12 fade_bottom">
                    <div class="service-card item">
                        <div class="text"><h2><a href="{{ route('service.single') }}">01. Grafik Desainer</a></h2></div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/img-01.jpg') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-12 fade_bottom">
                    <div class="service-card item active">
                        <div class="text"><h2><a href="{{ route('service.single') }}">02. Motion Grafik</a></h2></div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/img-02.jpg') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-12 fade_bottom">
                    <div class="service-card item">
                        <div class="text"><h2><a href="{{ route('service.single') }}">03. Produksi Video</a></h2></div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/img-03.jpg') }}" alt=""></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start contact section -->
    <section class="contact-section-s2 section-padding">
        <div class="container">
            <div class="contact-wrap">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12">
                        <div class="contact-from">
                            <h3>let's <span>Work Together</span></h3>
                            <p>Wujudkan visi brand Anda bersama kami</p>
                            <form action="{{ route('contact.send') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-12">
                                        <label>Nama Lengkap</label>
                                        <input type="text" name="name" placeholder="Nama Anda" required>
                                    </div>
                                    <div class="col-lg-6 col-12">
                                        <label>Alamat Email</label>
                                        <input type="email" name="email" placeholder="example@example.com" required>
                                    </div>
                                    <div class="col-12">
                                        <label>Jenis Layanan</label>
                                        <select name="subject" required>
                                            <option value="">Pilih Layanan</option>
                                            <option value="Grafik Desainer">Grafik Desainer</option>
                                            <option value="Motion Grafik">Motion Grafik</option>
                                            <option value="Produksi Video">Produksi Video</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label>Pesan</label>
                                        <textarea name="message" placeholder="Ceritakan project Anda..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit">KIRIM PESAN</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="contact-image">
                    <div class="round-shape"><img src="{{ asset('assets/images/contact-round-shape.svg') }}" alt=""></div>
                    <div class="image"><img src="{{ asset('assets/images/contact-img.png') }}" alt=""></div>
                </div>
            </div>
        </div>
    </section>

@endsection
