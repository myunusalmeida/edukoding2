@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-1">{{ $material->title ?? $material->file_name }}</h4>
                    <p class="text-muted mb-0">{{ $material->file_name }}</p>
                </div>
                <a href="{{ route('siswa.materi.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="ratio ratio-16x9 shadow-sm border rounded">
                <iframe src="{{ Storage::url($material->file_path) }}" title="PDF Materi" frameborder="0">
                    <p>Browser Anda tidak mendukung iframe. Silakan <a
                            href="{{ Storage::url($material->file_path) }}">klik di sini</a> untuk melihat
                        berkas.</p>
                </iframe>
            </div>

            <div class="mt-3 d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Diunggah {{ $material->created_at->diffForHumans() }}
                </small>
                <a href="{{ Storage::url($material->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    Buka di Tab Baru
                </a>
            </div>
        </div>
    </div>

@endsection
