@extends('layouts.app')

@section('title', 'Tim Kami')
@section('meta_description', 'Kenali tim kreatif Budaak Korporaat - Desainer, videografer, dan spesialis motion grafik berpengalaman di Banda Aceh, Indonesia.')

@section('content')

    <!-- Start team -->
    <section class="team-section-s2 section-padding">
        <div class="container">
            <div class="title">
                <h2 class="poort-text poort-in-right">Tim Kami</h2>
                <div class="title-bottom">
                    <h3 class="poort-text poort-in-right">Kenali <span>Anggota Tim</span> Kami</h3>
                    <a href="{{ route('about') }}"> <span class="rolling-text">Tentang Kami</span>
                        <i class="ti-arrow-top-right"></i></a>
                </div>
            </div>
            <div class="row">
                @php
                    $members = [
                        ['img' => '5', 'name' => 'Leslie Alexander', 'role' => 'Graphic Designer'],
                        ['img' => '6', 'name' => 'Aleesha Brown',    'role' => 'Marketing Expert'],
                        ['img' => '7', 'name' => 'James Baker',      'role' => 'Project Manager'],
                        ['img' => '8', 'name' => 'Sarah Wilson',     'role' => 'Motion Designer'],
                    ];
                @endphp
                @foreach($members as $member)
                <div class="col-lg-3 col-md-6 col-12 fade_bottom">
                    <div class="team-card">
                        <div class="image">
                            <img src="{{ asset('assets/images/team/'.$member['img'].'.jpg') }}" alt="{{ $member['name'] }}">
                            <img src="{{ asset('assets/images/team/'.$member['img'].'.jpg') }}" alt="{{ $member['name'] }}">
                            <ul>
                                <li><a href="#"><i class="ti-facebook"></i></a></li>
                                <li><a href="#"><i class="ti-twitter-alt"></i></a></li>
                                <li><a href="#"><i class="ti-instagram"></i></a></li>
                                <li><a href="#"><i class="ti-linkedin"></i></a></li>
                            </ul>
                        </div>
                        <div class="text">
                            <h2><a href="#">{{ $member['name'] }}</a></h2>
                            <span>{{ $member['role'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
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
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> development</h2>
            </div>
        </div>
    </section>

@endsection
