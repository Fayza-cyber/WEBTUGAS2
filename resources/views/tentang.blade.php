@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<!-- HERO SLIDE -->
<section id="home" class="hero">
    <img class="hero-img" src="{{ asset('images/studytour.png') }}" alt="hero">
    
    <div class="hero-overlay"></div> <!-- lapisan gradasi -->

    <div class="hero-contenttentang">
        <div class="hero-left-border"></div>
        <h1>TENTANG KAMI</h1>
    </div>
</section>

<!-- PROFIL -->
<section class="section profil">
    <h2 class="section-title">PROFIL</h2>
    <p>
        Didirikan pada tahun 2018, ini membuktikan bahwa INAKLUG merupakan konsultasi pendidikan internasional
        yang berpengalaman, terbesar, terpercaya, dan juga memiliki jam terbang yang tinggi untuk melayani para
        anak-anak muda Indonesia untuk menuntut ilmu di berbagai negara maju.
    </p>
</section>

    <!-- VISI & MISI -->
    <div class="visi-misi-container">
        <div class="visi-misi-item">
            <img src="{{ asset('images/visi.png') }}" alt="Visi">
            <h3>VISI</h3>
            <p>Membangun sumber daya manusia Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.</p>
        </div>
        <div class="visi-misi-item">
            <img src="{{ asset('images/misi.png') }}" alt="Misi">
            <h3>MISI</h3>
            <p>Membangun sumber daya manusia Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.</p>
        </div>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section class="layanan-section" id="layanan">
    <div class="btn-group">
        <button class="btn-outline-oval">LAYANAN KAMI</button>
        <div class="btn-group layanan-btn">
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
