<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title')</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <!-- Font Awesome (ikon panah, search, hamburger, dll) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-left">
            <img class="logo-img" src="{{ asset('images/inaklug.png') }}" alt="Inaklug Logo">
            <div class="logo">Inaklug</div>
        </div>
        
    <!-- Tombol hamburger -->
    <button id="navbar-toggler" class="hamburger">
        <i class="fas fa-bars"></i>
    </button>

        <div class="nav-center" id="nav-menu">
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/tentang') }}" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang Kami</a>
            <a href="{{ url('/layanan') }}" class="{{ request()->is('layanan') ? 'active' : '' }}">Layanan Kami</a>
            <a href="{{ url('/artikel') }}" class="{{ request()->is('artikel') ? 'active' : '' }}">Artikel</a>
            <a href="{{ url('/hubungi') }}" class="{{ request()->is('hubungi') ? 'active' : '' }}">Hubungi Kami</a>
        </div>

        <div class="nav-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Ketik pencarian">
            </div>
            <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>copyright © 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
    </footer>

    <!-- SCRIPT: Toggle Menu -->
<script>
    const hamburger = document.querySelector('.hamburger');
    const navCenter = document.querySelector('.nav-center');
    const navRight = document.querySelector('.nav-right');

    hamburger.addEventListener('click', () => {
        navCenter.classList.toggle('show');
        navRight.classList.toggle('show');
    });
</script>

</body>
</html>
