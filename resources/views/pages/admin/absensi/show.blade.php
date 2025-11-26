@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <a href="{{ route('admin.laporan') }}" class="btn btn-light border">
                <i class="bx bx-arrow-back"></i> Kembali
            </a>
            <h4 class="mb-3 mt-2">
                Absensi Tutor - {{ $kelas->kelas->nama_kelas }}
            </h4>

            <p class="mb-0"><strong>Siswa:</strong> {{ $kelas->siswa->name }}</p>
            <p><strong>Tutor:</strong> {{ $kelas->penugasan->tutor->name }}</p>

            <hr>

            <form method="GET" action="{{ route('admin.laporan.show', $kelas->id) }}" class="row g-3 mb-3">
                <div class="col-auto">
                    <select name="bulan" class="form-select form-select-sm">
                        @foreach (range(1, 12) as $i)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <select name="tahun" class="form-select form-select-sm">
                        @foreach (range(date('Y') - 5, date('Y') + 1) as $th)
                            <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>
                                {{ $th }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button class="btn btn-primary btn-sm">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Pertemuan</th>
                            <th>Tanggal</th>
                            <th>Status Tutor</th>
                            <th>Gaji</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($filteredPertemuan as $p)
                            @php
                                $sesi = $p->sesi_cached;
                                $status = $p->status ?? (optional(optional($sesi)->absensi)->status ?? '-');
                            @endphp
                            <tr>
                                <td>{{ $p->pertemuan_ke }}</td>
                                <td>{{ $p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $status == 'hadir' ? 'success' : ($status == 'izin' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($status === 'hadir')
                                        <strong>Rp {{ number_format($p->gaji ?? 0, 0, ',', '.') }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.laporan.detail', [$kelas->id, $p->id]) }}"
                                        class="btn btn-sm btn-info">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Tidak ada pertemuan pada bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-end">
                <h5><strong>TOTAL GAJI BULAN INI : Rp {{ number_format($totalGaji ?? 0, 0, ',', '.') }}</strong></h5>
            </div>

        </div>
    </div>
@endsection
