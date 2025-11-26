@extends('layouts.app')

@section('content')
    <h4 class="mb-4">{{ $title }}</h4>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="25%">Tutor</th>
                    <td>{{ $sesi->penugasan->tutor->name }}</td>
                </tr>

                <tr>
                    <th>Tanggal</th>
                    <td>{{ $sesi->tanggal_sesi }}</td>
                </tr>

                <tr>
                    <th>Nama Siswa</th>
                    <td>{{ $pendaftaran->siswa->name }}</td>
                </tr>

                <tr>
                    <th>Kelas</th>
                    <td>{{ $pendaftaran->kelas->nama_kelas }}</td>
                </tr>

                <tr>
                    <th>Pertemuan</th>
                    <td>{{ $pertemuan }}</td>
                </tr>

                <tr>
                    <th>Waktu</th>
                    <td>{{ $sesi->jam_mulai }}</td>
                </tr>

                <tr>
                    <th>Sesi</th>
                    <td>{{ ucfirst($pendaftaran->mode) }}</td>
                </tr>

                <tr>
                    <th>Jadwal Hari</th>
                    <td>{{ $pendaftaran->hari_preferensi }}</td>
                </tr>

                <tr>
                    <th>Jam</th>
                    <td>{{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}</td>
                </tr>

                <tr>
                    <th>Dokumentasi</th>
                    <td>
                        @if ($absensi->bukti_foto)
                            <img src="{{ asset('storage/' . $absensi->bukti_foto) }}" class="img-fluid rounded"
                                style="max-width: 280px;">
                        @else
                            <span class="text-muted">Tidak ada dokumentasi</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Laporan</th>
                    <td>{{ $absensi->catatan ?: '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('siswa.laporan.index') }}" class="btn btn-secondary">Kembali</a>

        </div>
    </div>
@endsection
