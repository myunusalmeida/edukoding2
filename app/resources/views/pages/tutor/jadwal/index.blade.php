@extends('layouts.app')

@section('content')

    <h4 class="mb-4">{{ $title }}</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if ($jadwal->count() == 0)
                <p class="text-muted">Belum ada jadwal mengajar.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($jadwal as $s)
                                @php
                                    $isToday = \Carbon\Carbon::parse($s->tanggal_sesi)->isToday();
                                @endphp

                                <tr @if ($isToday) class="table-info" @endif>
                                    <td>{{ \Carbon\Carbon::parse($s->tanggal_sesi)->format('d M Y') }}</td>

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

                                    <td>
                                        @if ($s->status !== 'selesai')
                                            <a href="{{ route('tutor.absensi.create', $s->id) }}"
                                                class="btn btn-primary btn-sm">
                                                Absen
                                            </a>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Absen</button>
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
