@extends('admin.layouts.admin')

@section('title', 'Edit Berita')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Home / Berita /</span> Edit Berita</h4>

        <div class="row">
            <div class="col-xl">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Berita</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.berita.update', $berita->slug) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="formFile" class="form-label">Gambar Berita</label>
                                <input class="form-control @error('image') is-invalid @enderror" name="image" type="file"
                                    id="formFile" accept="image/*" />
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <!-- Preview Gambar -->
                                <div class="mt-3">
                                    <img id="imagePreview"
                                        src="{{ $berita->image ? asset('storage/' . $berita->image) : '' }}"
                                        alt="Preview Gambar" class="img-thumbnail rounded"
                                        style="max-width: 250px; max-height: 250px; object-fit: cover; {{ $berita->image ? '' : 'display: none;' }}" />
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="judul-berita">Judul Berita</label>
                                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                                    id="judul-berita" placeholder="Masukkan judul berita" autocomplete="off"
                                    value="{{ old('judul', $berita->judul) }}" />
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="slug-berita">Slug Berita (dibuat otomatis)</label>
                                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                                    id="slug-berita" placeholder="Slug akan terisi otomatis dari judul"
                                    value="{{ old('slug', $berita->slug) }}" readonly />
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="basic-default-message">Konten Berita</label>
                                <textarea id="basic-default-message" name="konten"
                                    class="form-control @error('konten') is-invalid @enderror"
                                    placeholder="Masukkan konten berita">{{ old('konten', $berita->konten) }}</textarea>
                                @error('konten')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlSelect1" class="form-label">Status Publish</label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                    id="exampleFormControlSelect1" name="status" aria-label="Default select example">
                                    <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>
                                        Draft</option>
                                    <option value="published" {{ old('status', $berita->status) == 'published' ? 'selected' : '' }}>Published
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="html5-date-input" class="col-md-2 col-form-label">Tanggal</label>
                                <input name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                                    type="date"
                                    value="{{ old('tanggal', \Illuminate\Support\Carbon::parse($berita->tanggal)->format('Y-m-d')) }}"
                                    id="html5-date-input" />
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('admin.berita') }}" class="btn btn-secondary">Cancel</a>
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
                var judulInput = document.getElementById('judul-berita');
                var slugInput = document.getElementById('slug-berita');
                var formFile = document.getElementById('formFile');
                var imagePreview = document.getElementById('imagePreview');

                function generateSlug(text) {
                    return text
                        .toString()
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-')
                        .replace(/^-+|-+$/g, '');
                }

                judulInput.addEventListener('input', function () {
                    slugInput.value = generateSlug(judulInput.value);
                });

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