@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kelas</th>
                            <th>Siswa</th>
                            <th>Tutor</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($kelas as $k)
                            <tr>
                                <td>{{ $k->kelas->nama_kelas }}</td>
                                <td>{{ $k->siswa->name }}</td>
                                <td>{{ $k->penugasan->tutor->name }}</td>
                                <td>
                                    <a href="{{ route('admin.laporan.show', $k->id) }}" class="btn btn-sm btn-primary">
                                        Lihat Absensi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
