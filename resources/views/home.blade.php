@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Budaak Korporaat - Creative Agency berbasis di Banda Aceh, Indonesia. Spesialis Grafis, Motion Grafik, Produksi Video, Live Streaming, dan Fotografi.')
@section('headerStyle', '')

@section('content')

    <!-- Start of hero -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-wrap">
                <div class="title">
                    <div class="splittext-line">
                        <div class="p-style">
                            <p>Creative agency based in Banda Aceh, Indonesia</p>
                            <i class="ti-arrow-top-right"></i>
                        </div>
                        <h2 class="italic">Creative</h2>
                        <h2 class="normal">branding <img src="{{ asset('assets/images/slider/imoje.png') }}" alt=""></h2>
                        <h2 class="text-stroke">w<img src="{{ asset('assets/images/slider/text-o.png') }}" alt="">rks.</h2>
                        <div class="p-style-s2">
                            <p>Your ideas, our canvas</p>
                        </div>
                    </div>
                    <div class="content_middle">
                        <img src="{{ asset('assets/images/slider/bg-img.jpg') }}" alt="">
                    </div>
                </div>
                <div class="start new_img-animet">
                    <img data-speed="0.8" src="{{ asset('assets/images/slider/start.svg') }}" alt="">
                </div>
            </div>
        </div>
        <div class="bg-shape">
            <img src="{{ asset('assets/images/slider/bg-shap.svg') }}" alt="">
        </div>
        <div class="round-shape">
            <img src="{{ asset('assets/images/slider/round-shape.png') }}" alt="">
        </div>
    </section>

    <!-- Start partners -->
    <section class="partners-section fade_bottom">
        <h2 class="d-none">No Content</h2>
        <div class="container">
            <ul class="partners-slider">
                <li><div><img src="{{ asset('assets/images/partners/1.png') }}" alt=""></div></li>
                <li><div><img src="{{ asset('assets/images/partners/2.png') }}" alt=""></div></li>
                <li><div><img src="{{ asset('assets/images/partners/3.png') }}" alt=""></div></li>
                <li><div><img src="{{ asset('assets/images/partners/4.png') }}" alt=""></div></li>
                <li><div><img src="{{ asset('assets/images/partners/5.png') }}" alt=""></div></li>
                <li><div><img src="{{ asset('assets/images/partners/2.png') }}" alt=""></div></li>
            </ul>
        </div>
    </section>

    <!-- Start about -->
    <section class="about-section">
        <div class="container">
            <div class="about-wraper">
                <h2 class="splittext-line">Agensi Branding <span>Berpengalaman</span>
                    Menyediakan Berbagai Layanan Digital Komprehensif
                    Keahlian Desain & <span class="color">Development</span>
                    Tim kami yang berdedikasi siap membantu Anda menciptakan
                    solusi <span class="line">kreatif....</span>
                    <img src="{{ asset('assets/images/about-1.png') }}" alt="">
                </h2>
                <p class="wow fadeInUp" data-wow-delay="0.8s">Tim kami yang berdedikasi siap membantu Anda menciptakan solusi kreatif yang tidak hanya menarik, tetapi juga efektif dalam meningkatkan nilai brand dan performa bisnis Anda.</p>
                <div class="fade_bottom">
                    <a href="{{ route('about') }}"> <span class="rolling-text">Selengkapnya</span>
                        <i class="ti-arrow-top-right"></i></a>
                </div>
                <div class="funfact wow fadeInUp" data-wow-delay="0.8s">
                    <div class="item">
                        <h3><span class="odometer" data-count="60">00</span>+</h3>
                        <p><span>Projects Completed</span><i class="ti-arrow-top-right"></i></p>
                    </div>
                    <div class="item">
                        <h3><span class="odometer" data-count="43">00</span>+</h3>
                        <p><span>Happy Clients</span> <i class="ti-arrow-top-right"></i></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start service -->
    <section class="service-section section-padding">
        <div class="container">
            <div class="title poort-text poort-in-right">
                <h2>OUR SERVICES</h2>
                <h3>our <span>Services</span></h3>
            </div>
            <div class="row g-0">
                <div class="col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                    <div class="service-card item">
                        <div class="text">
                            <span>Strategi komunikasi yang tepat sasaran</span>
                            <h2><a href="{{ route('service.single') }}">Consulting/Strategy</a></h2>
                        </div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/1.png') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                    <div class="service-card item">
                        <div class="text">
                            <span>Identitas visual yang memorable</span>
                            <h2><a href="{{ route('service.single') }}">Product/Brand Identity</a></h2>
                        </div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/2.png') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                    <div class="service-card item active">
                        <div class="text">
                            <span>Desain website yang user-friendly</span>
                            <h2><a href="{{ route('service.single') }}">UI-UX/Web Design</a></h2>
                        </div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/3.png') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                    <div class="service-card item">
                        <div class="text">
                            <span>Analisis pasar dan kompetitor</span>
                            <h2><a href="{{ route('service.single') }}">Market Consultancy</a></h2>
                        </div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/4.png') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                    <div class="service-card item">
                        <div class="text">
                            <span>Konten yang engage dan converts</span>
                            <h2><a href="{{ route('service.single') }}">Social Media Marketing</a></h2>
                        </div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/5.png') }}" alt=""></div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                    <div class="service-card item">
                        <div class="text">
                            <span>Kampanye digital yang terukur</span>
                            <h2><a href="{{ route('service.single') }}">Digital Marketing</a></h2>
                        </div>
                        <a href="{{ route('service.single') }}" class="icon"><i class="ti-arrow-top-right"></i></a>
                        <div class="image"><img src="{{ asset('assets/images/service/6.png') }}" alt=""></div>
                    </div>
                </div>
            </div>
            <a href="{{ route('service') }}" class="service-all scroll-text-animation btn-wrapper btn-move" data-animation="fade_from_bottom">More<br>Service</a>
        </div>
    </section>

    <!-- Start text-animation -->
    <section class="text-animation fade_bottom">
        <div class="marquee_container text-slider">
            <div class="marquee">
                <div class="item">
                    <div><img src="{{ asset('assets/images/stert.svg') }}" alt=""><h2>Motion Graphics</h2></div>
                    <div><img src="{{ asset('assets/images/stert.svg') }}" alt=""><h2>Graphics Designer</h2></div>
                    <div><img src="{{ asset('assets/images/stert.svg') }}" alt=""><h2>Creative partner</h2></div>
                </div>
            </div>
            <div class="marquee">
                <div class="item">
                    <div><img src="{{ asset('assets/images/stert.svg') }}" alt=""><h2>Motion Graphics</h2></div>
                    <div><img src="{{ asset('assets/images/stert.svg') }}" alt=""><h2>Graphics Designer</h2></div>
                    <div><img src="{{ asset('assets/images/stert.svg') }}" alt=""><h2>Creative partner</h2></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start project -->
    <section class="project-section section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="title poort-text poort-in-right">
                        <h2>Selected <span>Works..</span></h2>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="project-btn">
                        <a href="{{ route('project') }}" class="theme-btn">
                            <span class="rolling-text">All Project</span>
                            <i class="ti-arrow-top-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="sortable-gallery">
                <div class="gallery-filters"></div>
                <div class="row gallery-container">
                    <div class="col col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                        <div class="project-card project-video">
                            <video src="{{ asset('assets/images/project/1.mp4') }}" loop muted playsinline autoplay class="project-video-bg"></video>
                            <div class="text">
                                <h2><a href="{{ route('project.single') }}">Branding UMKM Lokal</a></h2>
                                <span>Branding</span><span>UI/UX</span>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                        <div class="project-card project-video">
                            <video src="{{ asset('assets/images/project/2.mp4') }}" loop muted playsinline autoplay class="project-video-bg"></video>
                            <div class="text">
                                <h2><a href="{{ route('project.single') }}">Motion Event Visual</a></h2>
                                <span>Branding</span><span>UI/UX</span>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                        <div class="project-card project-video">
                            <video src="{{ asset('assets/images/project/3.mp4') }}" loop muted playsinline autoplay class="project-video-bg"></video>
                            <div class="text">
                                <h2><a href="{{ route('project.single') }}">Social Media Campaign</a></h2>
                                <span>Branding</span><span>UI/UX</span>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-12 scroll-text-animation" data-animation="fade_from_bottom">
                        <div class="project-card project-video">
                            <video src="{{ asset('assets/images/project/4.mp4') }}" loop muted playsinline autoplay class="project-video-bg"></video>
                            <div class="text">
                                <h2><a href="{{ route('project.single') }}">Website Korporat</a></h2>
                                <span>Branding</span><span>UI/UX</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start marquee -->
    <section class="marquee-section fade_bottom">
        <div class="marquee_container">
            <div class="marquee">
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> branding</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> product design</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> digital marketing</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> art direction</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> motion graphics</h2>
            </div>
            <div class="marquee">
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> strategy</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> product design</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> digital marketing</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> art direction</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> development</h2>
            </div>
        </div>
    </section>

    <!-- Start fanfuct -->
    <section class="fanfuct-section section-padding">
        <div class="container">
            <div class="top-content">
                <div class="title">
                    <h3 class="splittext-line">company <span>inside..</span></h3>
                </div>
                <div class="left-image wow zoomIn" data-wow-delay="1.1s">
                    <img src="{{ asset('assets/images/fanfact-1.png') }}" alt="">
                </div>
                <div class="right-image wow zoomIn" data-wow-delay="1.1s">
                    <img src="{{ asset('assets/images/fanfact-2.png') }}" alt="">
                </div>
            </div>
            <div class="funfact-wrap">
                <div class="row">
                    <div class="col col-lg-4 col-md-4 col-12 wow fadeIn" data-wow-delay="0.4s">
                        <div class="item">
                            <h3>Tim Profesional</h3>
                            <h2><span class="odometer" data-count="22">00</span>+</h2>
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-4 col-12 wow fadeIn" data-wow-delay="0.6s">
                        <div class="item">
                            <h3>Tahun Pengalaman</h3>
                            <h2><span class="odometer" data-count="15">00</span>+</h2>
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-4 col-12 wow fadeIn" data-wow-delay="0.8s">
                        <div class="item">
                            <h3>Jam Kerja Kreatif</h3>
                            <h2><span class="odometer" data-count="25">00</span>k</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-shape">
            <img src="{{ asset('assets/images/funfact-bg-shape.svg') }}" alt="">
        </div>
    </section>

    <!-- Start award -->
    <section class="award-section section-padding">
        <div class="container">
            <div class="title">
                <h2 class="poort-text poort-in-right"><span>Penghargaan & Pengakuan</span></h2>
                <div class="poort-text poort-in-right">
                    <h3>Cek <span>Penghargaan</span> & Pencapaian Kami</h3>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-5 col-12 scroll-text-animation" data-animation="fade_from_left">
                    <div class="image">
                        <div class="image-1"><img src="{{ asset('assets/images/awards/1.jpg') }}" alt=""></div>
                        <div class="image-2"><img src="{{ asset('assets/images/awards/2.jpg') }}" alt=""></div>
                        <div class="image-3"><img src="{{ asset('assets/images/awards/3.jpg') }}" alt=""></div>
                        <div class="image-4"><img src="{{ asset('assets/images/awards/start.svg') }}" alt=""></div>
                        <div class="bg-text"><h1>Pencapaian</h1></div>
                    </div>
                </div>
                <div class="col-lg-7 col-12">
                    <div class="content">
                        <ul>
                            <li class="scroll-text-animation" data-animation="fade_from_right">
                                <div class="text"><span>2022-2024</span><h2><a href="#">100+ Klien Puas</a></h2></div>
                                <a href="#"><i class="ti-arrow-top-right"></i></a>
                            </li>
                            <li class="scroll-text-animation" data-animation="fade_from_right">
                                <div class="text"><span>2023</span><h2><a href="#">Top Creative Agency Aceh</a></h2></div>
                                <a href="#"><i class="ti-arrow-top-right"></i></a>
                            </li>
                            <li class="scroll-text-animation" data-animation="fade_from_right">
                                <div class="text"><span>2023</span><h2><a href="#">Best Social Media Campaign</a></h2></div>
                                <a href="#"><i class="ti-arrow-top-right"></i></a>
                            </li>
                            <li class="scroll-text-animation" data-animation="fade_from_right">
                                <div class="text"><span>2024</span><h2><a href="#">Featured in Media</a></h2></div>
                                <a href="#"><i class="ti-arrow-top-right"></i></a>
                            </li>
                            <li class="scroll-text-animation" data-animation="fade_from_right">
                                <div class="text"><span>2024</span><h2><a href="#">Trusted by Leading Brands</a></h2></div>
                                <a href="#"><i class="ti-arrow-top-right"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start project-title -->
    <section class="project-title section-padding pt-0">
        <div class="container">
            <div class="title">
                <h2 class="splittext-line"><span>Have a</span> project <span>in mind?</span></h2>
                <div class="circel-shape">
                    <img src="{{ asset('assets/images/circel.svg') }}" alt="">
                </div>
                <div class="fade_bottom">
                    <a href="{{ route('contact') }}">
                        <span class="rolling-text">Let's Work Together</span>
                        <i class="ti-arrow-top-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Start testimonial -->
    <section class="testimonial-section">
        <div class="testimonial-wrap testimonial-slider">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 col-12">
                        <div class="image">
                            <div class="slider-nav">
                                <div class="item"><img src="{{ asset('assets/images/testimonial/1.png') }}" alt=""></div>
                                <div class="item"><img src="{{ asset('assets/images/testimonial/2.png') }}" alt=""></div>
                            </div>
                            <div class="start"><img src="{{ asset('assets/images/stert.svg') }}" alt=""></div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-12">
                        <div class="testimonial-content">
                            <h3>feedback<span>...</span></h3>
                            <div class="slider-text slider-for">
                                <div class="item">
                                    <p>Bekerja sama dengan Budaak Korporaat adalah pengalaman yang luar biasa. Tim mereka sangat responsif, kreatif, dan profesional.</p>
                                    <h4>Ahmad Rizki / <span>CEO Startup Lokal</span></h4>
                                </div>
                                <div class="item">
                                    <p>Sangat puas dengan hasil kerja tim Budaak Korporaat. Mereka tidak hanya memahami visi kami, tetapi juga memberikan solusi kreatif yang inovatif.</p>
                                    <h4>Siti Nurhaliza / <span>Marketing Manager</span></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="right-shape">
                <img src="{{ asset('assets/images/testimonial/right-shape.png') }}" alt="">
            </div>
            <div class="side-text-slid">
                <div class="marquee"><h2>testimonial</h2></div>
                <div class="marquee"><h2>testimonial</h2></div>
            </div>
        </div>
    </section>

    <!-- Start marquee s2 -->
    <section class="marquee-section-s2">
        <div class="marquee_container">
            <div class="marquee">
                <h2>Tim yang Powerful</h2>
                <h2><i class="ti-arrow-top-right"></i> <span>cost effective</span> <i class="ti-arrow-top-right"></i></h2>
                <h2>Hasil Profesional</h2>
            </div>
            <div class="marquee">
                <h2>Tim yang Powerful</h2>
                <h2><i class="ti-arrow-top-right"></i> <span>cost effective</span> <i class="ti-arrow-top-right"></i></h2>
                <h2>Hasil Profesional</h2>
            </div>
        </div>
    </section>

    <!-- Start team -->
    <section class="team-section">
        <div class="team-video-container">
            <img id="team-sequence-canvas" class="team-video-bg" src="{{ asset('assets/images/team/frames/frame_00000.jpg') }}" alt="Team">
            <div class="team-video-quote">
                <p> - Quality over quantity is what makes every result look exclusive and refined.</p>
            </div>
        </div>
    </section>

@endsection
