@extends('admin.layouts.admin')

@section('title', 'All Berita')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Home /</span> All Berita</h4>

        <div class="row mb-5">
            <div class="col-md-6 col-lg-4 mb-3">
                <a href="{{ route('admin.berita.create') }}" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center">
                            <i class="bx bx-plus-circle mb-3" style="font-size:50px; line-height:1;"></i>
                            <h3>Tambah Berita</h3>
                            <p>Klik disini untuk menambahkan Berita</p>
                        </div>
                    </div>
                </a>
            </div>
            @forelse($beritas as $berita)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100">
                        <img class="card-img-top" src="{{ asset('storage/' . $berita->image) }}"
                            style="height: 250px; object-fit: cover;" alt="Card image cap" />
                        <div class="card-body">
                            <span
                                class="badge me-2 mb-2 {{ $berita->status === 'published' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($berita->status) }}</span>
                            <small class="text-muted">{{ $berita->tanggal }}</small>
                            <h5 class="card-title">{{ $berita->judul }}</h5>

                            <div class="d-flex justify-content-between">
                                <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST"
                                    class="delete-berita-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                                <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-sm btn-outline-primary">Show
                                    & Edit</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100">
                        <img class="card-img-top" src="{{ asset('images/bg.jpg') }}" alt="Card image cap"
                            style="height: 250px; object-fit: cover;" />
                        <div class="card-body">
                            <h5 class="card-title">Ini adalah contoh berita</h5>
                            <p class="card-text">
                                Berita saat ini kosong.
                            </p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
        <!-- Examples -->
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-berita-form').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Yakin ingin menghapus?',
                        text: 'Berita yang dihapus tidak dapat dikembalikan!',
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