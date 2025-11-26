@extends('layouts.app')

@section('content')

    <h4 class="mb-4">Dashboard Tutor</h4>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Murid Aktif</p>
                    <h3 class="fw-bold">{{ $totalMurid }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Sesi Hari Ini</p>
                    <h3 class="fw-bold">{{ $totalSesiHariIni }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Sesi Minggu Ini</p>
                    <h3 class="fw-bold">{{ $totalSesiMingguIni }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Sesi Bulan Ini</p>
                    <h3 class="fw-bold">{{ $totalSesiBulanIni }}</h3>
                </div>
            </div>
        </div>

    </div>


    {{-- Sesi Hari Ini --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Sesi Hari Ini</h5>

            @if ($sesiHariIni->count() == 0)
                <p class="text-muted">Tidak ada sesi hari ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sesiHariIni as $s)
                                <tr>
                                    <td>{{ $s->penugasan->pendaftaran->siswa->name }}</td>
                                    <td>{{ $s->penugasan->pendaftaran->kelas->nama_kelas }}</td>
                                    <td>{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</td>
                                    <td>
                                        @if ($s->status === 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-warning">Belum</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>


    {{-- Sesi Minggu Ini --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Sesi Minggu Ini</h5>

            @if ($sesiMingguIni->count() == 0)
                <p class="text-muted">Tidak ada sesi minggu ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sesiMingguIni as $s)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($s->tanggal_sesi)->format('d M Y') }}</td>
                                    <td>{{ $s->penugasan->pendaftaran->siswa->name }}</td>
                                    <td>{{ $s->penugasan->pendaftaran->kelas->nama_kelas }}</td>
                                    <td>{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</td>
                                    <td>
                                        @if ($s->status === 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <a href="{{ route('tutor.absensi.create', $s->id) }}"
                                                class="btn btn-primary btn-sm">
                                                Absen
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@endsection
