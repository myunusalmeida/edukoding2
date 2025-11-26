@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Upload Sertifikat Murid</h4>
            <p class="text-muted small mb-0">Unggah sertifikat PDF atau gambar untuk setiap kelas yang sudah dituntaskan.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('tutor.sertifikat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Pilih Murid dan Kelas</label>
                        <select name="pendaftaran_id" class="form-select @error('pendaftaran_id') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($pendaftaran as $item)
                                <option value="{{ $item->id }}" {{ old('pendaftaran_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->siswa->name }} — {{ $item->kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('pendaftaran_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sertifikat (PDF / JPG / JPEG / PNG, max 5MB)</label>
                        <input type="file" name="sertifikat" class="form-control @error('sertifikat') is-invalid @enderror"
                            accept="application/pdf,image/png,image/jpeg" required>
                        @error('sertifikat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Simpan Sertifikat</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Status Sertifikat</h5>
            @if ($pendaftaran->isEmpty())
                <p class="text-muted mb-0">Belum ada murid yang ditugaskan.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Murid</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendaftaran as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->siswa->name }}</td>
                                    <td>{{ $item->kelas->nama_kelas }}</td>
                                    <td>
                                        @if ($item->sertifikat)
                                            <span class="badge bg-success">Sudah tersedia</span>
                                        @else
                                            <span class="badge bg-danger">Belum ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->sertifikat)
                                            <a href="{{ asset('storage/' . $item->sertifikat->file_path) }}"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                Lihat
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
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
