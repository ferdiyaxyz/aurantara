<nav class="navbar">
    <div class="logo">
        <a href="{{ route('home') }}">AURANTARA</a>
    </div>

    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('produk.index') }}">Produk</a></li>
        <li><a href="{{ route('about') }}">About Us</a></li>
        <li><a href="{{ route('kontak') }}">Kontak</a></li>

        @guest
            <li><a href="/login">Login</a></li>
            <li><a href="/register">Register</a></li>
        @endguest

        @auth
            <li><a href="/logout">Logout</a></li>
        @endauth
    </ul>
</nav>