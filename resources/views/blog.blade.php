@extends('layouts.app')

@section('title', 'Blog & Artikel')
@section('meta_description', 'Insight, tips, dan artikel seputar dunia kreatif dari tim Budaak Korporaat. Desain, videografi, branding, dan tren industri kreatif terkini.')

@section('content')
<section class="blog-section section-padding">
    <div class="container">
        <div class="title">
            <h2 class="poort-text poort-in-right">Insight & Artikel</h2>
            <div class="title-bottom">
                <h3 class="poort-text poort-in-right">Wawasan Kreatif <span>dari Budaak Korporaat</span></h3>
            </div>
        </div>
        <div class="row">
            @php
                $posts = [
                    ['img' => 'blog/1.jpg', 'title' => 'Tips Branding untuk UMKM', 'date' => '10 Jan 2025', 'cat' => 'Branding'],
                    ['img' => 'blog/2.jpg', 'title' => 'Tren Desain Grafis 2025', 'date' => '15 Feb 2025', 'cat' => 'Design'],
                    ['img' => 'blog/3.jpg', 'title' => 'Strategi Social Media Efektif', 'date' => '20 Mar 2025', 'cat' => 'Marketing'],
                ];
            @endphp
            @foreach($posts as $post)
            <div class="col-lg-4 col-md-6 col-12">
                <div class="blog-card">
                    <div class="image">
                        <img src="{{ asset('assets/images/'.$post['img']) }}" alt="{{ $post['title'] }}">
                    </div>
                    <div class="content">
                        <span class="cat">{{ $post['cat'] }}</span>
                        <h2><a href="{{ route('blog.single') }}">{{ $post['title'] }}</a></h2>
                        <span class="date">{{ $post['date'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
