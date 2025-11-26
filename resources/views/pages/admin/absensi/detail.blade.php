@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h4>Detail Absensi – Pertemuan {{ $pertemuan->pertemuan_ke }}</h4>

            <p><strong>Kelas:</strong> {{ $kelas->kelas->nama_kelas }}</p>
            <p><strong>Siswa:</strong> {{ $kelas->siswa->name }}</p>
            <p><strong>Tutor:</strong> {{ optional(optional($kelas->penugasan)->tutor)->name ?? '-' }}</p>

            <hr>

            <table class="table table-bordered">
                <tr>
                    <th>Tanggal Mengajar</th>
                    <td>{{ optional($sesi)->tanggal_sesi ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Jam Mulai</th>
                    <td>{{ optional($sesi)->jam_mulai ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Jam Selesai</th>
                    <td>{{ optional($sesi)->jam_selesai ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Status Tutor</th>
                    <td>{{ ucfirst(optional($absensi)->status ?? '-') }}</td>
                </tr>

                <tr>
                    <th>Catatan Tutor</th>
                    <td>{{ optional($absensi)->catatan ?? '-' }}</td>
                </tr>
            </table>

        </div>
    </div>
@endsection
