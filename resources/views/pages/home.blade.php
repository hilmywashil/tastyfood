<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Rasa</title>
    @include('layouts.components.link')
</head>

<body>
    <!-- HEADER NORMAL -->
    <header class="header-main">
        <div class="header-home">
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

    <!-- HEADER STICKY -->
    <header class="header-sticky" id="headerSticky">
        <div class="header-home">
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
    <section class="wrapper-white-2">
        <div class="hero">
            <div class="title" data-aos="fade-up">
                <div class="divider"></div>
                <h1>Cita Rasa Nusantara <br> <b>dalam Setiap Sajian</b></h1>
                <p>Nikmati hidangan khas Indonesia yang diolah dari rempah-rempah pilihan, resep autentik, dan
                    bahan-bahan segar untuk menghadirkan pengalaman kuliner yang tak terlupakan. Indonesia memiliki
                    kekayaan kuliner yang beragam dengan cita rasa khas dari setiap daerah</p>
                <a class="btn-black" href="{{ route('tentang') }}">TENTANG KAMI</a>
            </div>
            <div class="hero-img">
                <img src="{{ asset('images/opor-ayam.webp') }}" alt="hero-img">
            </div>
        </div>
    </section>
    <section class="wrapper-white-1">
        <div class="tentang-home" data-aos="fade-up">
            <h1>Tentang Kami</h1>
            <p>Nikmati hidangan khas Indonesia yang diolah dari rempah-rempah pilihan, resep autentik, dan bahan-bahan
                segar untuk menghadirkan pengalaman kuliner yang tak terlupakan. Indonesia memiliki kekayaan kuliner
                yang beragam dengan cita rasa khas dari setiap daerah
            </p>
            <div class="divider"></div>
        </div>
    </section>
    <section class="wrapper-image-menu">
        <div class="menu" data-aos="fade-up">
            <div class="menu-card">
                <img src="{{ asset('images/nasi-goreng.webp') }}" alt="menu">
                <h2>Nasi Goreng</h2>
                <p>Nasi goreng dengan bumbu khas Indonesia, dipadukan telur, ayam, udang, acar, dan kerupuk yang
                    menggugah selera.</p>
            </div>
            <div class="menu-card">
                <img src="{{ asset('images/rendang.webp') }}" alt="menu">
                <h2>Rendang Sapi</h2>
                <p>Daging sapi yang dimasak perlahan menggunakan santan dan rempah-rempah hingga menghasilkan rasa
                    gurih, pedas, dan kaya akan aroma.</p>
            </div>
            <div class="menu-card">
                <img src="{{ asset('images/sate.webp') }}" alt="menu">
                <h2>Sate Ayam</h2>
                <p>Potongan ayam pilihan yang dibakar sempurna dan disajikan dengan bumbu kacang khas serta lontong
                    hangat.</p>
            </div>
            <div class="menu-card">
                <img src="{{ asset('images/soto.webp') }}" alt="menu">
                <h2>Soto Ayam</h2>
                <p>Kuah kaldu ayam yang gurih dipadukan suwiran ayam, telur rebus, soun, dan taburan bawang goreng,
                    cocok dinikmati kapan saja.</p>
            </div>
        </div>
    </section>
    <section class="wrapper-white-2">
        <div class="berita-home-container">
            <h1 class="berita-home-title" data-aos="fade-up">BERITA TERBARU</h1>
            <div class="berita-home" data-aos="fade-up">
                <div class="left">
                    @if ($latestBerita)

                        <div class="card">
                            <div class="card-image">
                                <img src="{{ asset('storage/' . $latestBerita->image) }}" alt="Food">
                            </div>

                            <div class="card-content">
                                <h3>{{ $latestBerita->judul }}</h3>
                                <p>
                                    {{ Str::limit(strip_tags($latestBerita->konten), 400) }}
                                </p>
                                <div class="card-footer">
                                    <a href="{{ route('berita.show', $latestBerita->slug) }}">Baca selengkapnya</a>
                                    <span class="dots">•••</span>
                                </div>
                            </div>
                        </div>

                    @else

                    @endif
                </div>
                <div class="right">

                    @forelse($othersBerita as $others)
                        <div class="card">
                            <div class="card-image">
                                <img src="{{ asset('storage/' . $others->image) }}" alt="Food">
                            </div>

                            <div class="card-content">
                                <h3>{{ $others->judul }}</h3>

                                <p>
                                    {{ Str::limit(strip_tags($others->konten), 100) }}
                                </p>

                                <div class="card-footer">
                                    <a href="{{ route('berita.show', $others->slug) }}">Baca selengkapnya</a>
                                    <span class="dots">•••</span>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <section class="wrapper-white-1">
        <div class="gallery-home">
            <h1 data-aos="fade-up">GALERI KAMI</h1>
            <div class="content" data-aos="fade-up">
                @forelse($galeri as $item)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="Galeri">
                @empty
                    <img src="{{ asset('images/image-1.jpg') }}" alt="Galeri">
                    <img src="{{ asset('images/image-3.jpg') }}" alt="Galeri">
                    <img src="{{ asset('images/image-4.jpg') }}" alt="Galeri">
                    <img src="{{ asset('images/image-2.jpg') }}" alt="Galeri">
                    <img src="{{ asset('images/image-6.jpg') }}" alt="Galeri">
                    <img src="{{ asset('images/image-7.jpg') }}" alt="Galeri">
                @endforelse
            </div>
            <a class="btn-black" href="{{ route('galeri') }}" data-aos="fade-up">LIHAT LEBIH BANYAK</a>
        </div>
    </section>

    <div id="scrollTop">
        <svg width="50" height="50">
            <circle cx="25" cy="25" r="22"></circle>
        </svg>
        <i class="fa-solid fa-arrow-up"></i>
    </div>

    @include('layouts.partials.footer')

    @include('layouts.components.script')
</body>

</html>