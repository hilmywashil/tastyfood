@extends('admin.layouts.admin')

@section('title', 'All Messages')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Home /</span> All Messages</h4>

        <!-- Bootstrap Table with Caption -->
        <div class="card">
            <h5 class="card-header">Pesan Terbaru</h5>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <caption class="ms-4">
                        List of Projects
                    </caption>
                    <thead>
                        <tr>
                            <th>Subjek</th>
                            <th>Pengirim</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                            <tr>
                                <td><strong>{{ $msg->subjek }}</strong>
                                </td>
                                <td>{{ $msg->nama }}</td>
                                <td>
                                    <span
                                        class="badge {{ strtolower($msg->status) == 'belum_dibaca' ? 'bg-label-secondary' : 'bg-label-primary' }} me-1">
                                        {{ ucwords(str_replace('_', ' ', strtolower($msg->status))) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.message.show', $msg->id) }}"><i
                                                    class="bx bx-message me-1"></i> View</a>
                                            <form action="{{ route('admin.message.delete', $msg->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <td colspan="4" class="text-center">Tidak ada pesan saat ini.</td>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection