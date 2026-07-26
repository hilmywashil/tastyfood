@extends('layouts.page')

@section('title', $berita->judul)

@section('page-title', $berita->judul)

@section('content')
    <section class="wrapper-white-1">

        <div class="berita-detail" data-aos="fade-up">

            <!-- Featured Image -->
            <div class="featured-image">
                <img src="{{ asset('storage/' . $berita->image) }}" alt="Featured Image">
            </div>

            <!-- Meta -->
            <div class="berita-meta">
                <span>{{ $berita->tanggal }}</span>
                <span>•</span>
                <span>Admin</span>
            </div>

            <!-- Content -->
            <div class="berita-content">

                {!! $berita->konten !!}

            </div>

        </div>

    </section>
@endsection