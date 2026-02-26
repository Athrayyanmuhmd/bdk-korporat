@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('meta_description', 'Kenali lebih dekat Budaak Korporaat - Tim kreatif berpengalaman di Banda Aceh yang berdedikasi menghadirkan solusi visual terbaik untuk brand Anda.')

@section('content')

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
                        <h3><span class="odometer" data-count="150">00</span>+</h3>
                        <p><span>Projects Completed</span><i class="ti-arrow-top-right"></i></p>
                    </div>
                    <div class="item">
                        <h3><span class="odometer" data-count="50">00</span>+</h3>
                        <p><span>Happy Clients</span> <i class="ti-arrow-top-right"></i></p>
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
                        <div class="item"><h3>Tim Profesional</h3><h2><span class="odometer" data-count="22">00</span>+</h2></div>
                    </div>
                    <div class="col col-lg-4 col-md-4 col-12 wow fadeIn" data-wow-delay="0.6s">
                        <div class="item"><h3>Tahun Pengalaman</h3><h2><span class="odometer" data-count="15">00</span>+</h2></div>
                    </div>
                    <div class="col col-lg-4 col-md-4 col-12 wow fadeIn" data-wow-delay="0.8s">
                        <div class="item"><h3>Jam Kerja Kreatif</h3><h2><span class="odometer" data-count="25">00</span>k</h2></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-shape"><img src="{{ asset('assets/images/funfact-bg-shape.svg') }}" alt=""></div>
    </section>

    <!-- Start award -->
    <section class="award-section section-padding">
        <div class="container">
            <div class="title">
                <h2 class="poort-text poort-in-right"><span>Penghargaan & Pengakuan</span></h2>
                <div class="poort-text poort-in-right"><h3>Cek <span>Penghargaan</span> & Pencapaian Kami</h3></div>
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
                <div class="circel-shape"><img src="{{ asset('assets/images/circel.svg') }}" alt=""></div>
                <div class="fade_bottom">
                    <a href="{{ route('contact') }}">
                        <span class="rolling-text">Let's Work Together</span>
                        <i class="ti-arrow-top-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Start project slider -->
    <section class="project-section-s3 section-padding">
        <div class="container">
            <div class="title">
                <div class="left">
                    <div class="left-content">
                        <div class="splittext-line"><h2>Work</h2></div>
                    </div>
                    <img class="scroll-text-animation" data-animation="fade_from_bottom" src="{{ asset('assets/images/ab-arrow.png') }}" alt="">
                </div>
                <div class="right poort-text poort-in-right">
                    <h3>Kami <span>menyediakan</span> ide brilian untuk mengembangkan <span>startup — agensi</span> dengan brand Anda yang tajam.</h3>
                </div>
            </div>
        </div>
        <div class="project-wrapper">
            <div class="swiper project-slider-active">
                <div class="swiper-wrapper">
                    @foreach(['p1','p2','p3','p4'] as $img)
                    <div class="swiper-slide">
                        <a href="{{ route('project.single') }}">
                            <div class="project-box">
                                <img src="{{ asset('assets/images/project/'.$img.'.jpg') }}" alt="image">
                                <img src="{{ asset('assets/images/project/'.$img.'.jpg') }}" alt="image">
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="swiper s2 project-slider-active" dir="rtl">
                <div class="swiper-wrapper">
                    @foreach(['p5','p6','p7','p8'] as $img)
                    <div class="swiper-slide">
                        <a href="{{ route('project.single') }}">
                            <div class="project-box">
                                <img src="{{ asset('assets/images/project/'.$img.'.jpg') }}" alt="image">
                                <img src="{{ asset('assets/images/project/'.$img.'.jpg') }}" alt="image">
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Start fanfuct-s2 -->
    <section class="fanfuct-section-s2">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12 fade_bottom">
                    <div class="item btn-wrapper btn-move"><h2><span class="odometer" data-count="15">00</span>+</h2><h3>Tahun Pengalaman</h3></div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 fade_bottom">
                    <div class="item btn-wrapper btn-move active"><h2><span class="odometer" data-count="22">00</span>+</h2><h3>Tim Profesional</h3></div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 fade_bottom">
                    <div class="item btn-wrapper btn-move"><h2><span class="odometer" data-count="25">00</span>k</h2><h3>Jam Kerja Kreatif</h3></div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 fade_bottom">
                    <div class="item btn-wrapper btn-move"><h2><span class="odometer" data-count="402">00</span>+</h2><h3>Klien Worldwide</h3></div>
                </div>
            </div>
        </div>
    </section>

@endsection
