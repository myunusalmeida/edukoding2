@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Raport</h4>
        <a href="{{ route('raport.create') }}" class="btn btn-primary">+ Tambah Raport</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Nilai</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($raport as $r)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $r->pendaftaran->siswa->name }}</td>
                                <td>{{ $r->pendaftaran->kelas->nama_kelas }}</td>
                                <td>{{ $r->nilai }}</td>
                                <td>{{ $r->catatan_tutor }}</td>
                                <td>
                                    <a href="{{ route('raport.destroy', $r->id) }}" class="btn btn-sm btn-danger">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada raport</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
