@extends('layouts.page')

@section('title', 'Berita')

@section('page-title', 'BERITA KAMI')

@section('content')
    <section class="wrapper-white-2">
        <div class="berita-highlight" data-aos="fade-up">
            <div class="left">
                <img src="{{ asset('images/bg.jpg') }}" alt="">
            </div>
            <div class="right">
                <h1>APA SAJA MAKANAN KHAS NUSANTARA?</h1>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Libero voluptatum odit vel dolorem quod
                    eligendi harum tenetur illo numquam earum repellendus est quidem vero, iste, placeat sequi totam non?
                    Nostrum?</p>
                <a href="{{ route('berita.show') }}" class="btn-black">BACA SELENGKAPNYA</a>
            </div>
        </div>
    </section>
    <section class="wrapper-white-1">
        <div class="berita-more" data-aos="fade-up">
            <h1>BERITA LAINNYA</h1>
            <div class="berita-grid">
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