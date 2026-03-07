@extends('layouts.page')

@section('title', 'Apa Saja Makanan Khas Nusantara?')

@section('page-title', 'APA SAJA MAKANAN KHAS NUSANTARA?')

@section('content')
    <section class="wrapper-white-1">

        <div class="berita-detail" data-aos="fade-up">

            <!-- Featured Image -->
            <div class="featured-image">
                <img src="{{ asset('images/bg.jpg') }}" alt="Featured Image">
            </div>

            <!-- Meta -->
            <div class="berita-meta">
                <span>12 Maret 2026</span>
                <span>•</span>
                <span>Admin</span>
            </div>

            <!-- Content -->
            <div class="berita-content">

                <p>
                    Indonesia dikenal sebagai negara yang memiliki kekayaan kuliner yang sangat beragam.
                    Setiap daerah memiliki makanan khas yang mencerminkan budaya dan tradisi masyarakatnya.
                </p>

                <p>
                    Dari Sabang sampai Merauke, berbagai hidangan lezat dapat ditemukan. Mulai dari
                    rendang dari Sumatera Barat, gudeg dari Yogyakarta, hingga papeda dari Papua.
                    Setiap makanan memiliki cita rasa yang unik dan menggugah selera.
                </p>

                <h3>Keunikan Kuliner Nusantara</h3>

                <p>
                    Keunikan makanan khas Nusantara terletak pada penggunaan rempah-rempah yang melimpah.
                    Rempah seperti kunyit, jahe, lengkuas, dan serai memberikan aroma serta rasa yang khas.
                </p>

                <p>
                    Selain itu, cara memasak tradisional yang diwariskan secara turun-temurun juga
                    menjadi faktor penting dalam mempertahankan cita rasa autentik dari setiap hidangan.
                </p>

                <p>
                    Oleh karena itu, kuliner Nusantara tidak hanya sekadar makanan, tetapi juga bagian
                    dari identitas budaya bangsa yang patut dilestarikan.
                </p>

            </div>

        </div>

    </section>
@endsection