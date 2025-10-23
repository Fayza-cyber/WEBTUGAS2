<!-- NURFAYZA AZAHRAH -->
<!-- 41523010008 -->
@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- HERO -->
<section class="hero-home">
    <img class="hero-imghome" src="{{ asset('images/picgedung.png') }}" alt="Gedung">
    <div class="hero-content">
        <h1>INGIN KULIAH DAN BERKARIR DI LUAR NEGERI?</h1>
        <a href="#layanan" class="hero-btn">SELENGKAPNYA ▾</a>
    </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="section about">
    <h2 class="section-title">TENTANG KAMI</h2>
    <p class="lead">
        INAKLUG adalah Konsultan Pendidikan Internasional di Indonesia yang sudah memberangkatkan lebih dari 3000 mahasiswa Indonesia yang ingin kuliah, perjalanan wisata dan berkarir di negara maju di dunia.
    </p>
    <hr class="divider">
</section>

<!-- LAYANAN KAMI -->
<section id="layanan" class="section layanan">
    <h2 class="section-title">LAYANAN KAMI</h2>

    <div class="cards">
        @php
            $layanan = [
                ['img'=>'bachelor.png','title'=>'Studi S1 - Bachelor'],
                ['img'=>'master.png','title'=>'Studi S2 - Master'],
                ['img'=>'phd.jpg','title'=>'Studi S3 - Ph.D'],
                ['img'=>'kursus.png','title'=>'Kursus Bahasa Asing'],
                ['img'=>'studytour.png','title'=>'Study Tour'],
                ['img'=>'ausbildung.jpg','title'=>'Ausbildung']
            ];
        @endphp

        @foreach($layanan as $item)
        <article class="card">
            <img src="{{ asset('images/'.$item['img']) }}" alt="{{ $item['title'] }}">
            <div class="overlay-layanan"></div>
            <h3 class="card-title">{{ $item['title'] }}</h3>
        </article>
        @endforeach
    </div>
</section>

<!-- MITRA -->
<section class="section mitra">
    <h3 class="section-title">MITRA KAMI</h3>
    <div class="partners">
        <div class="partner-card"><img src="{{ asset('images/aviation.jpg') }}" alt="Aviation"></div>
        <div class="partner-card"><img src="{{ asset('images/adrew.png') }}" alt="Andrew"></div>
        <div class="partner-card"><img src="{{ asset('images/htw.png') }}" alt="HTW"></div>
        <div class="partner-card"><img src="{{ asset('images/studygroup.png') }}" alt="StudyGroup"></div>
    </div>
</section>

<!-- CTA -->
<section class="section cta">
    <div class="cta-inner">
        <div class="cta-text">
            <h3>GRATIS KONSELING STUDI DI LUAR NEGERI !!!</h3>
            <p>Konsultasi seputar kuliah / bekerja di Luar Negeri</p>
        </div>
        <a class="cta-btn" href="#hubungi">MULAI KONSULTASI ▾</a>
    </div>
</section>

<!-- ARTIKEL -->
<section id="artikel" class="section artikel">
    <h2 class="section-title">ARTIKEL TERBARU</h2>
    <div class="article-grid">
        <article class="article-card">
            <img src="{{ asset('images/studijerman.png') }}" alt="">
            <h4>5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman</h4>
        </article>
        <article class="article-card">
            <img src="{{ asset('images/korona.png') }}" alt="">
            <h4>Uni Eropa Menghadapi Virus Corona</h4>
        </article>
        <article class="article-card">
            <img src="{{ asset('images/bahasajerman.png') }}" alt="">
            <h4>Belajar Bahasa Jerman Bersama Goethe Institut</h4>
        </article>
        <article class="article-card">
            <img src="{{ asset('images/gatescambride.png') }}" alt="">
            <h4>Apa Itu Gates Cambridge? Yuk Cari Tahu</h4>
        </article>
    </div>
</section>

<!-- HUBUNGI KAMI -->
<section class="hubungi-section" id="hubungi">
    <h2>Hubungi Kami</h2>
    <h3>Kantor Pusat</h3>
    <p>
        Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat<br>
        Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701<br>
    </p>

    <div class="btn-group hubungi-btn">
        <button class="btn-gradient-oval">LOKASI KAMI</button>
        <button class="btn-gradient-oval">KIRIM PESAN</button>
    </div>
</section>
@endsection
