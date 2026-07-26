@extends('admin.layouts.admin')

@section('title', 'Edit Galeri')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Home / Galeri /</span> Edit Galeri</h4>

        <div class="row">
            <div class="col-xl">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Galeri</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="formFile" class="form-label">Gambar Galeri</label>
                                <input class="form-control @error('image') is-invalid @enderror" name="image" type="file"
                                    id="formFile" accept="image/*" />
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <!-- Preview Gambar -->
                                <div class="mt-3">
                                    <img id="imagePreview"
                                        src="{{ $galeri->image ? asset('storage/' . $galeri->image) : '' }}"
                                        alt="Preview Gambar" class="img-thumbnail rounded"
                                        style="max-width: 250px; max-height: 250px; object-fit: cover; {{ $galeri->image ? '' : 'display: none;' }}" />
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="judul-galeri">Judul Galeri</label>
                                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                                    id="judul-galeri" placeholder="Masukkan judul galeri" autocomplete="off"
                                    value="{{ old('judul', $galeri->judul) }}" />
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="deskripsi-galeri">Deskripsi Galeri</label>
                                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                                    id="deskripsi-galeri" rows="4"
                                    placeholder="Masukkan deskripsi galeri (opsional)">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('admin.galeri') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var formFile = document.getElementById('formFile');
                var imagePreview = document.getElementById('imagePreview');

                formFile.addEventListener('change', function (e) {
                    var file = e.target.files[0];
                    if (file) {
                        var reader = new FileReader();
                        reader.onload = function (event) {
                            imagePreview.src = event.target.result;
                            imagePreview.style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });
        </script>
    @endpush

@endsection