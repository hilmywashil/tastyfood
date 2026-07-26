<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Dapur Rasa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @include('layouts.components.link')
</head>

<body>

    <header class="header-sticky" id="headerSticky">
        <div class="header-page">
            <div class="logo">
                <a href="{{ route('home') }}" style="text-decoration: none; color: inherit;">
                    <h1>Dapur Rasa</h1>
                </a>
            </div>
            <div class="nav-link">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('tentang') }}">Tentang</a>
                <a href="{{ route('berita') }}">Berita</a>
                <a href="{{ route('galeri') }}">Galeri</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </div>
        </div>
    </header>
    <section class="wrapper-page">
        <div class="page-banner">
            <div class="page-header">
                <div class="logo">
                    <a href="{{ route('home') }}" style="text-decoration: none; color: inherit;">
                        <h1>Dapur Rasa</h1>
                    </a>
                </div>
                <div class="nav-link">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('tentang') }}">Tentang</a>
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('galeri') }}">Galeri</a>
                    <a href="{{ route('kontak') }}">Kontak</a>
                </div>
            </div>
            <div class="page-title">
                <h1 data-aos="fade-up">@yield('page-title')</h1 </div>
            </div>

    </section>

    @yield('content')

    @include('layouts.partials.footer')

    <div id="scrollTop">
        <svg width="50" height="50">
            <circle cx="25" cy="25" r="22"></circle>
        </svg>
        <i class="fa-solid fa-arrow-up"></i>
    </div>

    @include('layouts.components.script')
</body>

</html>