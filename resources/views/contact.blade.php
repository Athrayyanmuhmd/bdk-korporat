@extends('layouts.app')

@section('title', 'Hubungi Kami')
@section('meta_description', 'Hubungi Budaak Korporaat - Tim kreatif kami siap membantu project Anda. Berbasis di Banda Aceh, Indonesia.')

@section('content')    @if(session('success'))
    <div class="flash-notification flash-success">
        <strong>✅</strong> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="flash-notification flash-error">
        <strong>❌</strong> {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="flash-notification flash-error">
        @foreach($errors->all() as $error)
            <p style="margin:0 0 4px 0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <!--start of contact-page -->
    <section class="contact-page section-padding">
        <div class="container">
            <div class="office-info">
                <div class="row">
                    <div class="col col-lg-4 col-md-6 col-12">
                        <div class="office-info-item">
                            <div class="office-info-icon">
                                <div class="icon"><i class="fi flaticon-placeholder"></i></div>
                            </div>
                            <div class="office-info-text">
                                <h2>Alamat</h2>
                                <p>Banda Aceh, Indonesia</p>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-6 col-12">
                        <div class="office-info-item active">
                            <div class="office-info-icon">
                                <div class="icon"><i class="fi flaticon-phone-call"></i></div>
                            </div>
                            <div class="office-info-text">
                                <h2>Nomor Telepon</h2>
                                <p>+62 xxx-xxxx-xxxx</p>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-4 col-md-6 col-12">
                        <div class="office-info-item">
                            <div class="office-info-icon">
                                <div class="icon"><i class="fi flaticon-email"></i></div>
                            </div>
                            <div class="office-info-text">
                                <h2>Email</h2>
                                <p>hello@budaakkorporaat.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-wrap">
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="contact-left">
                            <h2>Get in touch</h2>
                            <p>Tim kami siap membantu Anda. Hubungi kami dan ceritakan project impian Anda.</p>
                            <img class="image" src="{{ asset('assets/images/contact-left-img.jpg') }}" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="contact-right">
                            <div class="title">
                                <h2>Kirim Pesan</h2>
                                <p>Isi form di bawah ini dan kami akan segera menghubungi Anda.</p>
                            </div>
                            <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                                @csrf
                                <div class="input-item">
                                    <input name="name" class="fild" type="text" placeholder="Nama Anda*" value="{{ old('name') }}" required>
                                    <label><i class="flaticon-user"></i></label>
                                </div>
                                <div class="input-item">
                                    <input name="email" class="fild" type="email" placeholder="Alamat Email*" value="{{ old('email') }}" required>
                                    <label><i class="flaticon-email"></i></label>
                                </div>
                                <div class="input-item">
                                    <input name="subject" class="fild" type="text" placeholder="Subjek" value="{{ old('subject') }}">
                                    <label><i class="ti-pencil"></i></label>
                                </div>
                                <div class="input-item">
                                    <textarea name="message" class="fild textarea" placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
                                    <label><i class="ti-new-window"></i></label>
                                </div>
                                <div class="input-item submitbtn">
                                    <button type="submit" class="fild theme-btn">
                                        <span class="rolling-text">Kirim Pesan</span>
                                        <i class="ti-arrow-top-right"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--start of map-section -->
    <section class="map-section">
        <h2 class="hidden">Contact map</h2>
        <div class="wpo-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63476.50440658218!2d95.31737!3d5.5483!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x304011a5d20a0b89%3A0x131bf50e6dc21e5!2sBanda%20Aceh!5e0!3m2!1sen!2sid!4v1547528325671"
                allowfullscreen></iframe>
        </div>
    </section>

@endsection
