@extends('layouts.app')

@section('content')
    <h4 class="mb-4">{{ $title }}</h4>

    <div class="row g-4">

        {{-- DETAIL TUTOR --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Informasi Tutor</h5>

                    <div class="mb-3">
                        <label class="text-muted d-block">Nama</label>
                        <span class="fw-semibold">{{ $tutor->name }}</span>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted d-block">Username</label>
                        <span>{{ $tutor->username }}</span>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted d-block">Telepon</label>
                        <span>{{ $tutor->phone }}</span>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted d-block">Alamat</label>
                        <span>{{ $tutor->alamat }}</span>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted d-block">Tanggal Lahir</label>
                        <span>{{ $tutor->tanggal_lahir }}</span>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted d-block">Role</label>
                        <span class="badge bg-primary">{{ ucfirst($tutor->role) }}</span>
                    </div>

                    <div>
                        <label class="text-muted d-block">Status</label>
                        @if ($tutor->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @elseif ($tutor->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>



        {{-- KETERSEDIAAN TUTOR --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Jadwal Ketersediaan Tutor</h5>

                    @php
                        // Helper hari angka → nama hari
                        $namaHari = [
                            1 => 'Senin',
                            2 => 'Selasa',
                            3 => 'Rabu',
                            4 => 'Kamis',
                            5 => 'Jumat',
                            6 => 'Sabtu',
                            7 => 'Minggu',
                        ];
                    @endphp

                    @if ($tutor->ketersediaan->count() == 0)
                        <p class="text-muted">Tutor belum memiliki jadwal ketersediaan.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Hari</th>
                                        <th>Jam Mulai</th>
                                        <th>Jam Selesai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tutor->ketersediaan as $k)
                                        <tr>
                                            <td>
                                                <strong>{{ $namaHari[$k->hari] ?? $k->hari }}</strong>
                                            </td>
                                            <td>{{ $k->jam_mulai }}</td>
                                            <td>{{ $k->jam_selesai }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
