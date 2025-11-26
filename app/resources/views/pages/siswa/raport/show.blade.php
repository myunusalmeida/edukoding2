@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h4 class="mb-3">Raport Pertemuan {{ $raport->pertemuan_ke }}</h4>

            <p><strong>Kelas:</strong> {{ $raport->pendaftaran->kelas->nama_kelas }}</p>
            <p><strong>Tutor:</strong> {{ $raport->pendaftaran->penugasan->tutor->name }}</p>

            <table class="table mt-3">
                <tr>
                    <th>Nilai</th>
                    <td>{{ $raport->nilai }}</td>
                </tr>
                <tr>
                    <th>Catatan Tutor</th>
                    <td>{{ $raport->catatan_tutor ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('siswa.raport.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
@endsection
