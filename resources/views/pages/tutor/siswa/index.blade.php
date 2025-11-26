@extends('layouts.app')

@section('content')
    <h4 class="mb-4">{{ $title }}</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if ($students->isEmpty())
                <p class="text-muted">Belum ada murid yang ditugaskan untuk Anda. Cek halaman penugasan admin untuk informasi lebih lanjut.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Mode</th>
                                <th>Status Pendaftaran</th>
                                <th>Sesi Mendatang</th>
                                <th>Sesi Terakhir</th>
                                <th>Jumlah Sesi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td>
                                        <strong>{{ $student['name'] }}</strong><br>
                                        <span class="small text-muted">
                                            {{ $student['email'] ?? '-' }} • {{ $student['phone'] ?? '-' }}
                                        </span><br>
                                        <span class="small text-muted">
                                            {{ $student['alamat'] ?? 'Alamat belum tersedia' }}
                                        </span><br>
                                        <span class="small text-muted">
                                            {{ $student['tanggal_lahir'] ? \Carbon\Carbon::parse($student['tanggal_lahir'])->format('d M Y') : 'Tanggal lahir tidak tersedia' }}
                                        </span>
                                    </td>
                                    <td>{{ $student['kelas'] }}</td>
                                    <td>{{ ucfirst($student['mode'] ?? '-') }}</td>
                                    <td>
                                        <span class="badge {{ $student['status'] === 'disetujui' ? 'bg-success' : 'bg-warning' }}">
                                            {{ ucfirst($student['status'] ?? 'diproses') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($student['next_session'])
                                            <div>{{ \Carbon\Carbon::parse($student['next_session']->tanggal_sesi)->format('d M Y') }}</div>
                                            <small class="text-muted">
                                                {{ $student['next_session']->jam_mulai }} - {{ $student['next_session']->jam_selesai }}
                                            </small>
                                        @else
                                            <span class="text-muted small">Tidak ada sesi mendatang</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($student['last_session'])
                                            <div>{{ \Carbon\Carbon::parse($student['last_session']->tanggal_sesi)->format('d M Y') }}</div>
                                            <small class="text-muted">
                                                {{ $student['last_session']->jam_mulai }} - {{ $student['last_session']->jam_selesai }}
                                            </small>
                                        @else
                                            <span class="text-muted small">Belum ada sesi selesai</span>
                                        @endif
                                    </td>
                                    <td>{{ $student['sesi_count'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
