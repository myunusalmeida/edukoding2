@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if ($sertifikat->isEmpty())
                <p class="text-muted mb-0">Sertifikat belum tersedia. Pastikan tutor sudah mengunggahnya setelah sesi selesai.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kelas</th>
                                <th>Tutor</th>
                                <th>Diunggah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sertifikat as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->pendaftaran->kelas->nama_kelas }}</td>
                                    <td>{{ $item->pendaftaran->penugasan->tutor->name ?? '-' }}</td>
                                    <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            Lihat Sertifikat
                                        </a>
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
