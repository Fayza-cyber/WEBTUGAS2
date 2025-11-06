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

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a2d9d5b5e4.js" crossorigin="anonymous"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid px-4">

            <!-- Logo -->
            <div class="nav-left d-flex align-items-center gap-2">
                <img class="logo-img" src="{{ asset('images/inaklug.png') }}" alt="Inaklug Logo">
                <div class="logo">Inaklug</div>
            </div>

            <!-- Tombol Hamburger -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navigasi -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="nav-center mx-auto">
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                    <a href="{{ url('/tentang') }}" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang Kami</a>
                    <a href="{{ url('/layanan') }}" class="{{ request()->is('layanan') ? 'active' : '' }}">Layanan Kami</a>
                    <a href="{{ url('/artikel') }}" class="{{ request()->is('artikel') ? 'active' : '' }}">Artikel</a>
                    <a href="{{ url('/hubungi') }}" class="{{ request()->is('hubungi') ? 'active' : '' }}">Hubungi Kami</a>
                </div>

                <!-- Search & Tombol -->
                <div class="nav-right ms-auto">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Ketik pencarian">
                    </div>
                    <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ✅ Tambahkan ini -->
    <button class="hamburger"><i class="fas fa-bars"></i></button>
</nav>

    <!-- KONTEN HALAMAN -->
    <main style="margin-top: 90px;">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>copyright © 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
