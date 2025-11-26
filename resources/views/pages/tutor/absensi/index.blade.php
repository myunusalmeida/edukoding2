@extends('layouts.app')

@section('content')
    <h4 class="mb-4">{{ $title }}</h4>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            {{-- FILTER BULAN & TAHUN --}}
            <form class="row g-3 mb-3">
                <div class="col-auto">
                    <select name="bulan" class="form-select">
                        @foreach (range(1, 12) as $i)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <select name="tahun" class="form-select">
                        @foreach (range(date('Y') - 5, date('Y') + 1) as $th)
                            <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>
                                {{ $th }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button class="btn btn-primary">Filter</button>
                </div>
            </form>


            {{-- TABEL ABSENSI --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Pertemuan</th>
                            <th>Waktu</th>
                            <th>Gaji</th>
                            {{-- <th>Aksi</th> --}}
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($absensi as $a)
                            @php
                                $sesi = $a->sesi;
                                $pend = $sesi->penugasan->pendaftaran;
                                $status = $a->status ?? '-';
                                $pertemuanKe =
                                    $pend->periode()->whereDate('tanggal', $sesi->tanggal_sesi)->first()
                                        ->pertemuan_ke ?? '-';
                            @endphp

                            <tr>
                                <td>{{ \Carbon\Carbon::parse($sesi->tanggal_sesi)->format('d/m/Y') }}</td>
                                <td>{{ $pend->siswa->name }}</td>
                                <td>{{ $pend->kelas->nama_kelas }}</td>
                                <td>{{ $pertemuanKe }}</td>
                                <td>{{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}</td>
                                <td>
                                    @if ($status === 'hadir')
                                        <strong>Rp {{ number_format($sesi->gaji, 0, ',', '.') }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                {{-- <td>
                                    <div class="d-flex gap-1">
                                        <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="#" class="btn btn-sm btn-secondary">Lihat</a>
                                    </div>
                                </td> --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Tidak ada absensi pada bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- TOTAL GAJI --}}
            <div class="mt-3 text-end">
                <h5><strong>TOTAL GAJI : Rp {{ number_format($totalGaji, 0, ',', '.') }}</strong></h5>
            </div>

        </div>
    </div>
@endsection
