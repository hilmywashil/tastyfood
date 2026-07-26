@extends('layouts.page')

@section('title', 'Berita')

@section('page-title', 'BERITA KAMI')

@section('content')
    <section class="wrapper-white-2">
        @if ($latestBerita)
            <div class="berita-highlight" data-aos="fade-up">
                <div class="left">
                    <img src="{{ asset('storage/' . $latestBerita->image) }}" alt="{{ $latestBerita->judul }}">
                </div>
                <div class="right">
                    <h1>{{ $latestBerita->judul }}</h1>
                    <p>{{ Str::limit(strip_tags($latestBerita->konten), 300) }}</p>
                    <a href="{{ route('berita.show', $latestBerita->slug) }}" class="btn-black">BACA SELENGKAPNYA</a>
                </div>
            </div>
        @else
            <div class="berita-highlight" data-aos="fade-up">
                <div class="left">
                    <img src="{{ asset('images/image-8.jpg') }}" alt="Featured Image">
                </div>
                <div class="right">
                    <h1>APA SAJA MAKANAN KHAS NUSANTARA?</h1>
                    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Libero voluptatum odit vel dolorem quod
                        eligendi harum tenetur illo numquam earum repellendus est quidem vero, iste, placeat sequi totam non?
                        Nostrum?</p>
                    <a href="#" class="btn-black">BACA SELENGKAPNYA</a>
                </div>
            </div>
        @endif
    </section>
    <section class="wrapper-white-1">
        <div class="berita-more" data-aos="fade-up">
            <h1>BERITA LAINNYA</h1>
            <div class="berita-grid">
                @forelse ($othersBerita as $others)
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('storage/' . $others->image) }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>{{ $others->judul }}</h3>

                            <p>{{ Str::limit(strip_tags($others->konten), 100) }}</p>

                            <div class="card-footer">
                                <a href="{{ route('berita.show', $others->slug) }}">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('images/image-1.jpg') }}" alt="Food">
                        </div>

                        <div class="card-content">
                            <h3>Lorem ipsum dolor sit amet, consectetur adipiscing elit</h3>

                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce
                                scelerisque magna aliquet cursus tempus. Duis viverra metus et
                                turpis elementum elementum.
                            </p>

                            <div class="card-footer">
                                <a href="{{ route('berita.show', $others->slug) }}">Baca selengkapnya</a>
                                <span class="dots">•••</span>
                            </div>
                        </div>
                    </div>
                @endforelse

            </div>
            @if ($othersBerita->hasPages())
                <div class="pagination" data-aos="fade-up">

                    @if (!$othersBerita->onFirstPage())
                        <a href="{{ $othersBerita->previousPageUrl() }}" class="page-btn prev">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    @endif

                    @foreach ($othersBerita->getUrlRange(1, $othersBerita->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="page-number {{ $page == $othersBerita->currentPage() ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if ($othersBerita->hasMorePages())
                        <a href="{{ $othersBerita->nextPageUrl() }}" class="page-btn next">
                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                    @endif

                </div>
            @endif
        </div>
    </section>
@endsection