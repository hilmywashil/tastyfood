@extends('admin.layouts.admin')

@section('title', 'All Galeri')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Home /</span> All Galeri</h4>

        <div class="row">
            <!-- Bootstrap carousel -->
            <div class="col-md">

                <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">

                    <ol class="carousel-indicators">
                        @forelse($carouselGaleri as $item)
                            <li data-bs-target="#carouselExample" data-bs-slide-to="{{ $loop->index }}"
                                class="{{ $loop->first ? 'active' : '' }}"></li>
                        @empty
                            <li data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></li>
                        @endforelse
                    </ol>

                    <div class="carousel-inner border rounded-3">
                        @forelse($carouselGaleri as $item)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img class="d-block w-100" src="{{ asset('storage/' . $item->image) }}"
                                    style="height: 400px; object-fit: cover;" alt="Slide {{ $loop->iteration }}" />
                                <div class="carousel-caption d-none d-md-block">
                                    <h3>{{ $item->judul ?? '' }}</h3>
                                    <p>{{ $item->deskripsi ?? '' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="carousel-item active">
                                <img class="d-block w-100" src="{{ asset('assets/img/elements/13.jpg') }}"
                                    style="height: 400px; object-fit: cover;" alt="First slide" />
                                <div class="carousel-caption d-none d-md-block">
                                    <h3>First slide</h3>
                                    <p>Eos mutat malis maluisset et, agam ancillae quo te, in vim congue pertinacia.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <a class="carousel-control-prev" href="#carouselExample" role="button" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExample" role="button" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="my-4"></div>
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
            <div class="col">
                <a href="{{ route('admin.galeri.create') }}" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                            <i class="bx bx-plus-circle mb-3" style="font-size:50px; line-height:1;"></i>
                            <h3>Tambah Galeri</h3>
                            <p>Klik disini untuk menambahkan Galeri</p>
                        </div>
                    </div>
                </a>
            </div>
            @forelse($gridGaleri as $galeri)
                <div class="col">
                    <div class="card h-100">
                        <img class="card-img-top" src="{{ asset('storage/' . $galeri->image) }}" alt="Card image cap"
                            style="height: 250px; object-fit: cover;" />
                        <div class="card-body">
                            <h5 class="card-title">{{ $galeri->judul }}</h5>
                            <p class="card-text">
                                {{ $galeri->deskripsi }}
                            </p>
                            <div class="d-flex justify-content-between">
                                <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST"
                                    class="delete-galeri-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                                <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-sm btn-outline-primary">Show
                                    & Edit</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col">
                    <div class="card h-100">
                        <img class="card-img-top" src="{{ asset('assets/img/elements/2.jpg') }}" alt="Card image cap"
                            style="height: 250px; object-fit: cover;" />
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text">
                                This is a longer card with supporting text below as a natural lead-in to additional content.
                                This content is a little bit longer.
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mb-5">
            {{ $gridGaleri->links() }}
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-galeri-form').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: 'Galeri yang dihapus tidak dapat dikembalikan!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush