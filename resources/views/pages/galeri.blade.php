@extends('layouts.page')

@section('title', 'Galeri')

@section('page-title', 'GALERI KAMI')

@section('content')
    <section class="wrapper-white-2">
        <div class="gallery-carousel">
            <div class="swiper mySwiper" data-aos="fade-up">

                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <img src="{{ asset('images/bg.jpg') }}">
                    </div>

                    <div class="swiper-slide">
                        <img src="{{ asset('images/bg.jpg') }}">
                    </div>

                    <div class="swiper-slide">
                        <img src="{{ asset('images/bg.jpg') }}">
                    </div>

                </div>

                <!-- tombol -->
                <div class="swiper-button-prev">
                    <i class="fa-solid fa-chevron-left"></i>
                </div>

                <div class="swiper-button-next">
                    <i class="fa-solid fa-chevron-right"></i>
                </div>


            </div>
        </div>
    </section>
    <section class="wrapper-white-1">
        <div class="gallery">
            <div class="content" data-aos="fade-up">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
                <img src="{{ asset('images/bg.jpg') }}" alt="Galeri">
            </div>
            <div class="pagination" data-aos="fade-up">
                <a href="#" class="page-btn prev">
                    <i class="fa-solid fa-angle-left"></i>
                </a>

                <a href="#" class="page-number active">1</a>
                <a href="#" class="page-number">2</a>
                <a href="#" class="page-number">3</a>
                <a href="#" class="page-number">4</a>

                <a href="#" class="page-btn next">
                    <i class="fa-solid fa-angle-right"></i>
                </a>
            </div>
        </div>

    </section>
@endsection