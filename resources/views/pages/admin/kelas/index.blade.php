@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Kelas</h4>
        <a href="{{ route('kelas.create') }}" class="btn btn-primary">+ Tambah Kelas</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Nama Kelas</th>
                            <th scope="col">Jenjang</th>
                            <th scope="col">Harga / Sesi</th>
                            <th scope="col">Ketersediaan</th>
                            <th scope="col">Jumlah Siswa</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kelas as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->nama_kelas }}</strong>
                                    <p class="text-muted mb-0">{{ Str::limit($row->deskripsi ?? '-', 50) }}</p>
                                </td>
                                <td>{{ $row->jenjang }}</td>
                                <td>Rp {{ number_format($row->harga_per_sesi, 0, ',', '.') }}</td>
                                <td>
                                    @if ($row->tersedia_online)
                                        <span class="badge rounded-pill bg-success">
                                            Online
                                        </span>
                                    @endif
                                    @if ($row->tersedia_offline)
                                        <span class="badge rounded-pill bg-info">
                                            Offline
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ number_format($row->pendaftaran_count) }} Siswa
                                </td>
                                <td>
                                    <a href="{{ route('kelas.edit', $row) }}" class="btn btn-sm btn-outline-primary me-2">
                                        Edit
                                    </a>
                                    <form action="{{ route('kelas.destroy', $row) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Belum ada data kelas. <a href="{{ route('kelas.create') }}">Tambah kelas baru</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
