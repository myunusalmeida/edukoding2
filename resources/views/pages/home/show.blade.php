@extends('layouts.landing')

@section('title', $kelas->nama_kelas . ' | Edukoding')

@section('content')
    <section>
        <a href="{{ route('home') }}"
            class="text-decoration-none text-muted small mb-3 d-inline-flex align-items-center gap-1">
            <i class="bx bx-left-arrow-alt"></i>
            Kembali
        </a>

        <div class="card rounded-4 shadow-sm border-0">
            <div class="card-body">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <p class="small text-uppercase text-muted mb-1">Detail Kelas</p>
                        <h1 class="fw-bold">{{ $kelas->nama_kelas }}</h1>
                        <p class="text-muted">
                            {{ $kelas->deskripsi ?? 'Deskripsi kelas belum tersedia. Hubungi admin untuk menambahkan detail program.' }}
                        </p>

                        <div class="d-flex flex-wrap gap-3 mb-3">
                            <span class="badge bg-light text-dark text-uppercase small">
                                {{ $kelas->jenjang ?? 'Semua jenjang' }}
                            </span>
                            <span
                                class="badge bg-light text-dark small">{{ $kelas->tersedia_online ? 'Online' : '' }}{{ $kelas->tersedia_online && $kelas->tersedia_offline ? ' • ' : '' }}{{ $kelas->tersedia_offline ? 'Offline' : '' }}
                            </span>
                        </div>

                        <ul class="list-unstyled text-muted mb-4 small">
                            <li class="mb-2"><i class="bx bx-wallet-alt me-1"></i>
                                Rp {{ number_format($kelas->harga_per_sesi, 0, ',', '.') }} / sesi</li>
                            <li class="mb-2"><i class="bx bx-user me-1"></i>
                                {{ $kelas->pendaftaran_count ?? 0 }} murid terdaftar</li>
                            <li class="mb-2"><i class="bx bx-calendar me-1"></i>
                                Sesi intensif 12 pertemuan dengan materi terkurasi dan akses rekaman.</li>
                        </ul>
                    </div>
                    <div class="col-lg-5 text-lg-end">
                        <span class="d-block text-muted small mb-2">Investasi pembelajaran</span>
                        <h3 class="fw-semibold display-6">
                            Rp {{ number_format($kelas->harga_per_sesi * 12, 0, ',', '.') }}
                        </h3>
                        <p class="text-muted small">Termasuk modul digital, tugas berkala, dan rekam sesi.</p>
                        <div class="d-flex justify-content-lg-end flex-wrap gap-2">
                            <a href="{{ route('pendaftaran-kelas.create') }}" class="btn btn-primary">
                                Daftar Sekarang
                            </a>
                            <a href="#hubungi" class="btn btn-outline-secondary">
                                Konsultasi Program
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section id="hubungi" class="mt-4 bg-white rounded-4 shadow-sm border p-4">
            <h4 class="fw-semibold mb-3">Butuh bantuan memilih kelas?</h4>
            <p class="text-muted mb-2">Tim konsultan kami siap bantu sesuaikan jadwal dan mode pembelajaran yang cocok.</p>
            <p class="text-muted small mb-0">Hubungi kami via WhatsApp atau email agar kamu segera mendapatkan solusi tepat.
            </p>
        </section>
    </section>
@endsection
