<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>

<body>
    <!-- HEADER NORMAL -->
    <header class="header-main">
        <div class="header-home">
            <div class="logo">
                <h1>Tasty Food</h1>
            </div>
            <div class="nav-link">
                <a href="#">Home</a>
                <a href="#">Tentang</a>
                <a href="#">Berita</a>
                <a href="#">Galeri</a>
                <a href="#">Kontak</a>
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
                <a href="#">Home</a>
                <a href="#">Tentang</a>
                <a href="#">Berita</a>
                <a href="#">Galeri</a>
                <a href="#">Kontak</a>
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
                <a class="btn-black" href="#">TENTANG KAMI</a>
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
            <h1>GALERI KAMI</h1>
            <div class="content">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
            </div>
            <a class="btn-black" href="#">LIHAT LEBIH BANYAK</a>
        </div>
    </section>
    <div id="scrollTop">
        <svg width="50" height="50">
            <circle cx="25" cy="25" r="22"></circle>
        </svg>
        <i class="fa-solid fa-arrow-up"></i>
    </div>
    <script>
        window.addEventListener("scroll", function () {

            const header = document.getElementById("headerSticky");

            if (window.scrollY > 150) {
                header.classList.add("show");
            } else {
                header.classList.remove("show");
            }

        });
    </script>
    <script>

        const scrollBtn = document.getElementById("scrollTop");
        const circle = document.querySelector("#scrollTop circle");

        const circumference = 138;

        window.addEventListener("scroll", function () {

            let scrollTop = document.documentElement.scrollTop;
            let scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

            let progress = scrollTop / scrollHeight;

            let offset = circumference - progress * circumference;

            circle.style.strokeDashoffset = offset;

            if (scrollTop > 300) {
                scrollBtn.classList.add("show");
            } else {
                scrollBtn.classList.remove("show");
            }

        });

        scrollBtn.addEventListener("click", function () {

            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });

        });

    </script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
</body>

</html>