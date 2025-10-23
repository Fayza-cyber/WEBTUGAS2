@extends('layouts.app')

@section('title', 'Layanan Kami - Inaklug')

@section('content')

<!-- HERO SECTION -->
<section id="home" class="hero-layanan">
    <img class="hero-img" src="{{ asset('images/gatescambride.png') }}" alt="hero">

    <div class="hero-overlay"></div>

    <div class="hero-content-layanan">
        <div class="hero-left-border"></div>
        <h1>LAYANAN KAMI</h1>
    </div>
</section>


<!-- LAYANAN KAMI -->
<section id="layanan" class="section layanan">
    <h2 class="section-title">Layanan Kami</h2>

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
            {{-- Card overlay dihapus --}}
        </article>
        @endforeach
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
