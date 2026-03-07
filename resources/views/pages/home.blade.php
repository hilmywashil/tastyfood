<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food</title>
    @include('layouts.components.link')
</head>

<body>
    <!-- HEADER NORMAL -->
    <header class="header-main">
        <div class="header-home">
            <div class="logo">
                <h1>Tasty Food</h1>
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
                <h1>Tasty Food</h1>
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
                <h1>Healthy <br> <b>Tasty Food</b></h1>
                <p>Tasty Food menghadirkan hidangan lezat dengan bahan berkualitas dan resep pilihan yang memadukan cita
                    rasa lokal dan internasional. Kami percaya bahwa setiap makanan harus memberikan pengalaman yang tak
                    terlupakan bagi setiap pelanggan.</p>
                <a class="btn-black" href="{{ route('tentang') }}">TENTANG KAMI</a>
            </div>
            <div class="hero-img">
                <img src="{{ asset('images/hero.png') }}" alt="hero-img">
            </div>
        </div>
    </section>
    <section class="wrapper-white-1">
        <div class="tentang-home" data-aos="fade-up">
            <h1>Tentang Kami</h1>
            <p>Tasty Food adalah restoran yang menghadirkan pengalaman kuliner istimewa dengan perpaduan rasa autentik
                dan sentuhan modern. Berdiri dengan komitmen untuk menyajikan makanan berkualitas tinggi, kami
                menggunakan bahan-bahan segar yang dipilih secara teliti untuk memastikan setiap hidangan memiliki rasa
                terbaik.
            </p>
            <div class="divider"></div>
        </div>
    </section>
    <section class="wrapper-image-menu">
        <div class="menu" data-aos="fade-up">
            <div class="menu-card">
                <img src="{{ asset('images/menu-1.png') }}" alt="menu">
                <h2>Garden Salad</h2>
                <p>Perpaduan sayuran segar dengan tahu lembut, telur rebus, jagung manis, tomat segar, dan kacang hijau
                    yang kaya nutrisi. Hidangan sehat yang ringan namun tetap mengenyangkan dan menyegarkan.</p>
            </div>
            <div class="menu-card">
                <img src="{{ asset('images/menu-4.png') }}" alt="menu">
                <h2>Fruit Delight</h2>
                <p>Kombinasi telur rebus dengan buah-buahan segar seperti anggur dan markisa yang memberikan perpaduan
                    rasa gurih dan manis alami. Cocok sebagai menu sehat yang menyegarkan.</p>
            </div>
            <div class="menu-card">
                <img src="{{ asset('images/menu-3.png') }}" alt="menu">
                <h2>Shrimp Ramen</h2>
                <p>Mie ramen hangat dengan kuah gurih yang kaya rasa, disajikan bersama udang segar, telur rebus, dan
                    tambahan petai yang memberikan sentuhan cita rasa khas.</p>
            </div>
            <div class="menu-card">
                <img src="{{ asset('images/menu-2.png') }}" alt="menu">
                <h2>Beef Broccoli</h2>
                <p>Irisan daging sapi yang dimasak dengan brokoli segar dan sayuran pilihan, ditumis dengan saus spesial
                    yang gurih dan aromatik sehingga menghasilkan hidangan yang lezat dan bergizi.</p>
            </div>
        </div>
    </section>
    <section class="wrapper-white-2">
        <div class="berita-home-container">
            <h1 class="berita-home-title" data-aos="fade-up">BERITA KAMI</h1>
            <div class="berita-home" data-aos="fade-up">
                <div class="left">
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('images/bg.jpg') }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit</h3>

                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas dictum, nulla vitae
                                varius ultricies, sapien arcu laoreet est, nec blandit nibh velit nec ex. Morbi euismod
                                lorem sollicitudin bibendum ornare. Aliquam erat volutpat. Quisque euismod diam vel
                                metus laoreet hendrerit. Phasellus fringilla viverra turpis, in scelerisque sapien
                                tempor vitae. Sed sed lorem vel lorem imperdiet molestie. Integer eu lorem rutrum est
                                interdum maximus. Etiam id nisl ac tellus pulvinar sollicitudin id non lacus.

                            <div class="card-footer">
                                <a href="#">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="right">
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('images/bg.jpg') }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit</h3>

                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce
                                scelerisque magna aliquet cursus tempus. Duis viverra metus et
                                turpis elementum elementum.
                            </p>

                            <div class="card-footer">
                                <a href="#">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('images/bg.jpg') }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit</h3>

                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce
                                scelerisque magna aliquet cursus tempus. Duis viverra metus et
                                turpis elementum elementum.
                            </p>

                            <div class="card-footer">
                                <a href="#">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('images/bg.jpg') }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit</h3>

                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce
                                scelerisque magna aliquet cursus tempus. Duis viverra metus et
                                turpis elementum elementum.
                            </p>

                            <div class="card-footer">
                                <a href="#">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('images/bg.jpg') }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit</h3>

                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce
                                scelerisque magna aliquet cursus tempus. Duis viverra metus et
                                turpis elementum elementum.
                            </p>

                            <div class="card-footer">
                                <a href="#">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="wrapper-white-1">
        <div class="gallery-home">
            <h1 data-aos="fade-up">GALERI KAMI</h1>
            <div class="content" data-aos="fade-up">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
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