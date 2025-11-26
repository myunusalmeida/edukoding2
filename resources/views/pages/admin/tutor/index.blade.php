@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Tutor</h4>
        <a href="{{ route('tutor.create') }}" class="btn btn-primary">+ Tambah Tutor</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tutor as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->name }}</strong>
                                    <p class="text-muted mb-0">{{ $row->role ?? '-' }}</p>
                                </td>
                                <td>{{ $row->username }}</td>
                                <td>
                                    <p class="mb-0">{{ $row->phone }}</p>
                                    <small class="text-muted">{{ $row->tanggal_lahir }}</small>
                                </td>
                                <td>
                                    <span
                                        class="badge rounded-pill {{ $row->status === 'aktif' ? 'bg-success' : ($row->status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ Str::limit($row->alamat ?? '-', 40) }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('tutor.show', $row) }}" class="btn btn-sm btn-info">
                                            Detail
                                        </a>
                                        <a href="{{ route('tutor.edit', $row) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form action="{{ route('tutor.destroy', $row) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Belum ada tutor, silakan tambah tutor baru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
