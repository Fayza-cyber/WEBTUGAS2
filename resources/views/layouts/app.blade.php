<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title')</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- CSS -->
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
<link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
<link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>
<body>

    <!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <img class="logo-img" src="{{ asset('images/inaklug.png') }}" alt="Inaklug Logo">
        <div class="logo">Inaklug</div>
    </div>

        <div class="nav-center">
            <a href="{{ url('/') }}"class="active">Home</a>
            <a href="{{ url('/tentang') }}"class="active">Tentang Kami</a>
            <a href="{{ url('/layanan') }}" class="active">Layanan Kami</a>
            <a href="{{ url('/artikel') }}">Artikel</a>
            <a href="{{ url('/hubungi') }}">Hubungi Kami</a>
        </div>
        <div class="nav-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Ketik pencarian">
            </div>
            <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
        </div>
    </div>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>copyright @ 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
    </footer>
</body>
</html>
