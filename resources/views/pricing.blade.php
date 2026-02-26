@extends('layouts.app')

@section('title', 'Harga & Paket')
@section('meta_description', 'Paket harga layanan kreatif Budaak Korporaat yang transparan dan terjangkau. Pilih paket yang sesuai kebutuhan branding dan konten Anda.')

@section('content')

    <!-- Start Pricing Page -->
    <div class="pricing-page section-padding">
        <div class="container">
            <div class="title text-center" style="margin-bottom: 50px;">
                <h2 class="poort-text poort-in-right">Paket <span>Harga</span></h2>
                <h3 class="poort-text poort-in-right">Pilih Paket yang <span>Sesuai</span> Kebutuhan Anda</h3>
            </div>
            <div class="row">
                @php
                    $plans = [
                        ['name' => 'Basic',    'price' => 'Rp 1.5jt',  'active' => false, 'desc' => 'Cocok untuk UMKM yang baru memulai branding.'],
                        ['name' => 'Premium',  'price' => 'Rp 3jt',    'active' => true,  'desc' => 'Paket terlaris untuk bisnis yang ingin berkembang.'],
                        ['name' => 'Business', 'price' => 'Rp 6jt',    'active' => false, 'desc' => 'Solusi lengkap untuk bisnis skala menengah ke atas.'],
                    ];
                @endphp
                @foreach($plans as $plan)
                <div class="col-xl-4 col-md-6">
                    <div class="pricing-card {{ $plan['active'] ? 'active' : '' }}">
                        <div class="title">
                            <h2>{{ $plan['name'] }}</h2>
                            <p>{{ $plan['desc'] }}</p>
                        </div>
                        <div class="pricing-top">
                            <h2>{{ $plan['price'] }}<sub> / bulan</sub></h2>
                        </div>
                        <a href="{{ route('contact') }}" class="theme-btn">
                            <span class="rolling-text">Pilih Paket</span>
                            <i class="ti-arrow-top-right"></i>
                        </a>
                        <ul>
                            <li>Desain Sosial Media</li>
                            <li>Laporan Analytics</li>
                            <li>Riset Keyword</li>
                            <li>Strategi Konten</li>
                            <li>Revisi Unlimited</li>
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Start marquee -->
    <section class="marquee-section fade_bottom">
        <div class="marquee_container">
            <div class="marquee">
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> branding</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> product design</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> digital marketing</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> motion graphics</h2>
            </div>
            <div class="marquee">
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> strategy</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> development</h2>
                <h2><img src="{{ asset('assets/images/stert-2.svg') }}" alt=""> art direction</h2>
            </div>
        </div>
    </section>

@endsection
