@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Tutor</th>
                            <th>Kelas</th>
                            <th>Pertemuan</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporan as $row)
                            @php
                                $sesi = $row->sesi;
                                $pend = $sesi->penugasan->pendaftaran;
                                $tutor = $sesi->penugasan->tutor;

                                $pertemuan =
                                    $pend->periode()->whereDate('tanggal', $sesi->tanggal_sesi)->first()
                                        ->pertemuan_ke ?? '-';

                            @endphp

                            <tr>
                                <td>{{ $sesi->tanggal_sesi }}</td>
                                <td>{{ $tutor->name }}</td>
                                <td>{{ $pend->kelas->nama_kelas }}</td>
                                <td>
                                    {{ $pend->periode()->whereDate('tanggal', $sesi->tanggal_sesi)->first()->pertemuan_ke ?? '-' }}
                                </td>
                                <td>{{ $sesi->jam_mulai }}</td>
                                <td>
                                    <a href="{{ route('siswa.laporan.show', $row->id) }}" class="btn btn-sm btn-secondary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    Belum ada laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
@endsection
