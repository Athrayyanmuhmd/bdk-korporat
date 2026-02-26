@extends('layouts.app')

@section('title', 'Portfolio')
@section('meta_description', 'Lihat karya-karya terbaik Budaak Korporaat. Portfolio lengkap desain grafis, video produksi, motion grafik, dan proyek kreatif lainnya.')

@section('content')

    <!-- Start project -->
    <section class="project-section section-padding pb-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="title poort-text poort-in-right">
                        <h2>Selected <span>Works..</span></h2>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="project-btn">
                        <a href="{{ route('contact') }}" class="theme-btn">
                            <span class="rolling-text">Contact us</span>
                            <i class="ti-arrow-top-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="sortable-gallery">
                <div class="gallery-filters"></div>
                <div class="row gallery-container">
                    @php
                        $projects = [
                            ['img' => '1.jpg', 'title' => 'Branding UMKM Lokal'],
                            ['img' => '2.jpg', 'title' => 'Motion Event Visual'],
                            ['img' => '3.jpg', 'title' => 'Social Media Campaign'],
                            ['img' => '4.jpg', 'title' => 'Website Korporat'],
                            ['img' => 'p1.jpg', 'title' => 'Brand Identity'],
                            ['img' => 'p2.jpg', 'title' => 'Digital Campaign'],
                            ['img' => 'p3.jpg', 'title' => 'Creative Branding'],
                            ['img' => 'p4.jpg', 'title' => 'UI/UX Design'],
                        ];
                    @endphp
                    @foreach($projects as $project)
                    <div class="col col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                        <div class="project-card">
                            <img src="{{ asset('assets/images/project/'.$project['img']) }}" alt="">
                            <div class="text">
                                <h2><a href="{{ route('project.single') }}">{{ $project['title'] }}</a></h2>
                                <span>Branding</span>
                                <span>UI/UX</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Start contact -->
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
