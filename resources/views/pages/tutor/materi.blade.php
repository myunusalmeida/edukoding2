@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('content')

    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4 class="fw-bold mb-3">Unggah PDF Pembelajaran</h4>

                    @if ($assignments->isEmpty())
                        <p class="text-muted mb-0">Belum ada penugasan mengajar yang tersedia.</p>
                    @else
                        <form action="{{ route('tutor.materi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label for="penugasan_id" class="form-label">Pilih Kelas</label>
                                    <select name="penugasan_id" id="penugasan_id"
                                        class="form-select @error('penugasan_id') is-invalid @enderror">
                                        <option value="">Pilih penugasan</option>
                                        @foreach ($assignments as $assignment)
                                            <option value="{{ $assignment->id }}"
                                                {{ old('penugasan_id') == $assignment->id ? 'selected' : '' }}>
                                                {{ $assignment->pendaftaran->kelas->nama_kelas ?? '-' }} —
                                                {{ $assignment->pendaftaran->siswa->name ?? 'Siswa' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('penugasan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="title" class="form-label">Judul Materi (opsional)</label>
                                    <input type="text" name="title" id="title"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title') }}">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="file" class="form-label">File PDF</label>
                                    <input type="file" name="file" id="file"
                                        class="form-control @error('file') is-invalid @enderror" accept="application/pdf">
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-primary w-100">Unggah</button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @foreach ($assignments as $assignment)
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="fw-bold mb-0">
                                    {{ $assignment->pendaftaran->kelas->nama_kelas ?? 'Kelas' }}
                                    —
                                    {{ $assignment->pendaftaran->siswa->name ?? 'Siswa' }}
                                </h5>
                                <small class="text-muted">
                                    {{ $assignment->pendaftaran->mode ?? 'Mode tidak tersedia' }}
                                </small>
                            </div>
                            <span class="badge bg-info text-dark">
                                {{ $assignment->materi->count() }} PDF
                            </span>
                        </div>

                        @if ($assignment->materi->isEmpty())
                            <p class="text-muted mb-0">Belum ada materi untuk penugasan ini.</p>
                        @else
                            <ul class="list-group list-group-flush">
                                @foreach ($assignment->materi as $material)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $material->title ?? $material->file_name }}</strong>
                                            <p class="mb-0 small text-muted">
                                                {{ $material->file_name }}
                                                • {{ $material->created_at->format('d M Y H:i') }}
                                            </p>
                                        </div>
                                        <a href="{{ Storage::url($material->file_path) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary">Unduh</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection
