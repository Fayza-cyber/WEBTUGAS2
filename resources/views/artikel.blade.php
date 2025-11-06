@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">

<!-- ================= HERO ================= -->
<section class="hero-artikel">
    <img src="{{ asset('images/pexels-photo-3184296.jpeg') }}" alt="Hero Image" class="hero-img">
    <div class="hero-overlay"></div>
    <div class="hero-content-artikel container">
        <h6>TIPS</h6>
        <h1>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h1>
    </div>
</section>

<!-- ================= MAIN CONTENT ================= -->
<main class="main-content">

    <!-- FEATURED SECTION -->
    <section class="featured">
        <div class="featured-grid">
            <article class="featured-card">
                <img src="{{ asset('images/korona.png') }}" alt="korona" class="korona">
                <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
            </article>

            <article class="featured-card">
                <img src="{{ asset('images/htw.png') }}" alt="htw" class="htw">
                <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
            </article>
        </div>
    </section>

    <hr class="divider">

    <!-- ================= MITRA KAMI ================= -->
    <section class="mitra">
        <h2 class="section-title">Mitra Kami</h2>

        <div class="mitra-grid">
            <div class="mitra-list">
                @php
                    $posts = [
                        ['img' => 'artikel1.jpg', 'title' => 'Langkah Mudah Meraih Beasiswa ke Luar Negeri', 'date' => 'Selasa, 18 Feb 2020 12:01 WIB'],
                        ['img' => 'artikel2.jpg', 'title' => 'Tips Menulis Motivation Letter agar Diterima', 'date' => 'Rabu, 19 Feb 2020 10:30 WIB'],
                        ['img' => 'artikel3.jpg', 'title' => 'Panduan Kuliah dan Kerja di Eropa', 'date' => 'Kamis, 20 Feb 2020 09:00 WIB'],
                        ['img' => 'artikel4.jpg', 'title' => 'Cara Adaptasi Cepat Saat Studi di Luar Negeri', 'date' => 'Jumat, 21 Feb 2020 15:45 WIB'],
                        ['img' => 'nurse2.jpg', 'title' => 'Peluang Karier Perawat Indonesia di Jepang', 'date' => 'Sabtu, 22 Feb 2020 13:15 WIB'],
                    ];
                @endphp

                @foreach ($posts as $p)
                    <article class="mitra-item">
                        <img src="{{ asset('images/' . $p['img']) }}" alt="thumb" class="mitra-thumb">
                        <div class="mitra-meta">
                            <h4 class="mitra-title">{{ $p['title'] }}</h4>
                            <div class="mitra-date">{{ $p['date'] }}</div>
                        </div>
                    </article>
                @endforeach
        <!-- Pagination -->
        <div class="pagination">
            <a href="#" class="arrow"><i class="fas fa-chevron-left"></i></a>
            <a href="#" class="page active">1</a>
            <a href="#" class="page">2</a>
            <a href="#" class="page">3</a>
            <a href="#" class="page">4</a>
            <a href="#" class="page">5</a>
            <a href="#" class="arrow"><i class="fas fa-chevron-right"></i></a>
        </div>

<!-- ================= HUBUNGI KAMI ================= -->
<section class="hubungi-section" id="hubungi">
    <h2>Hubungi Kami</h2>
    <h3>Kantor Pusat</h3>
    <p>
        Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat<br>
        Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701<br>
    </p>

    <div class="btn-group hubungi-btn">
        <button class="btn-gradient-oval">LOKASI KAMI</button>
        <button class="btn-gradient-oval" onclick="scrollToHubungi()">KIRIM PESAN</button>

    </div>
</section>

<script>
function scrollToHubungi() {
    const section = document.getElementById("hubungi");
    if (section) {
        section.scrollIntoView({ behavior: "smooth" });
    }
}
</script>

@endsection

