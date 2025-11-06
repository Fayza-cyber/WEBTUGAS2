@extends('layouts.app')
@section('title', 'Hubungi Kami')

@section('content')
<link rel="stylesheet" href="{{ asset('css/hubungi.css') }}">

<!-- HERO SECTION -->
<section id="home" class="hero-hubungi">
    <img class="hero-img" src="{{ asset('images/becak.png') }}" alt="hero">

    <div class="hero-overlay">
        <div class="hero-contenthubungi">
            <h1>HUBUNGI KAMI</h1>
        </div>
    </div>
</section>

<!-- FORM KONTAK -->
<section class="contact-section">
    <h2>KIRIM PESAN</h2>

    <!-- Tampilkan pesan sukses / error -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hubungi.kirim') }}" method="post" class="contact-form">
        @csrf
        <div class="form-group">
            <input type="text" name="nama" placeholder="Nama*" required value="{{ old('nama') }}">
            <input type="email" name="email" placeholder="Email*" required value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <input type="text" name="perusahaan" placeholder="Perusahaan/Organisasi" value="{{ old('perusahaan') }}">
            <input type="text" name="telepon" placeholder="Telepon" value="{{ old('telepon') }}">
        </div>

        <div class="form-group">
            <textarea name="pesan" placeholder="Isi Pesan*" required>{{ old('pesan') }}</textarea>
        </div>

    <div class="captcha-group">
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
        <button type="submit" class="btn-kirim">KIRIM PESAN</button>
    </div>


<!-- LOKASI KAMI -->
<section class="lokasi-section">
    <h2>LOKASI KAMI</h2>

    <div class="lokasi">
        <h3>Kantor Pusat</h3>
        <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone: (6285) 286754052 · Fax: (6285) 286754052</p>
        <p>Hotline: +6285286754052 / +6285286754052</p>
    </div>

    <div class="lokasi">
        <h3>Kantor Cabang</h3>
        <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone: (6285) 286754052 · Fax: (6285) 286754052</p>
        <p>Hotline: +6285286754052 / +6285286754052</p>
    </div>
</section>

<!-- load reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection
