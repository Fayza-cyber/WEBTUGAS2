<header class="navbar">
    <div class="logo">Inaklug</div>

    <nav class="nav-center">
        <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Home</a>
        <a href="{{ url('/tentang-kami') }}" class="{{ Request::is('tentang-kami') ? 'active' : '' }}">Tentang Kami</a>
        <a href="{{ url('/layanan-kami') }}" class="{{ Request::is('layanan-kami') ? 'active' : '' }}">Layanan Kami</a>
        <a href="#">Artikel</a>
        <a href="#hubungi">Hubungi Kami</a>
    </nav>

    <div class="nav-right">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Cari...">
        </div>
        <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
    </div>
</header>