@extends('admin.layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Pesan /</span> Detail Pesan
        </h4>

        <div class="row align-items-stretch">
            <!-- Message Card -->
            <div class="col-md-8 col-sm-12 d-flex">
                <div class="card overflow-hidden mb-4 w-100 h-100">
                    <h5 class="card-header">Isi Pesan</h5>
                    <div class="card-body" id="vertical-example">
                        <p>
                            {{ $message->pesan }}
                        </p>
                    </div>
                </div>
            </div>
            <!--/ Message Card -->

            <!-- Statistics Sidebar -->
            <div class="col-md-4 col-sm-12 d-flex">
                <div class="card mb-4 w-100 h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Informasi Pesan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Subjek</label>
                            <p class="mb-0">{{ $message->subjek }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Pengirim</label>
                            <p class="mb-0">{{ $message->nama }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Email</label>
                            <p class="mb-0">{{ $message->email }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Status</label>
                            <p class="mb-0">
                                <span
                                    class="badge {{ $message->status === 'belum_dibaca' ? 'bg-secondary' : 'bg-primary' }}">
                                    {{ $message->status === 'belum_dibaca' ? 'Belum Dibaca' : 'Dibaca' }}
                                </span>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Tanggal</label>
                            <p class="mb-0">{{ $message->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="d-grid gap-2">
                            @if ($message->status === 'belum_dibaca')
                                <form action="{{ route('admin.message.markAsRead', $message->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-check me-2"></i> Tandai Sudah Dibaca
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.message.markAsUnread', $message->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary">
                                        <i class="bx bx-x me-2"></i> Tandai Belum Dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Statistics Sidebar -->
        </div>
    </div>
@endsection