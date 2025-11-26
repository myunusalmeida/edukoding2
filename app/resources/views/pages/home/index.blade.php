@extends('layouts.landing')

@section('title', 'Edukoding | Kelas Unggulan')

@section('content')
    <section class="hero-section mb-5">
        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <p class="small text-uppercase text-muted mb-1">Program pembelajaran hybrid</p>
                        <h1 class="fw-bold">Temukan kelas yang pas untuk level kamu</h1>
                        <p class="text-muted">
                            Guru profesional, materi terbaru, dan fasilitas sesi online/offline. Pilih kelas, atur jadwal,
                            dan mulai perjalanan belajar yang terarah.
                        </p>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <a href="#kelas" class="btn btn-primary">Lihat Semua Kelas</a>
                            <button class="btn btn-outline-secondary">Hubungi Konsultan</button>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row row-cols-1 g-3">
                            <div class="col">
                                <div class="card border-0 bg-white shadow-sm rounded-3">
                                    <div class="card-body text-center">
                                        <p class="text-muted mb-1">Kelas aktif</p>
                                        <h3 class="m-0">{{ $kelas->count() ?: 0 }}+</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0 bg-white shadow-sm rounded-3">
                                    <div class="card-body text-center">
                                        <p class="text-muted mb-1">Murid terbimbing</p>
                                        <h3 class="m-0">350+</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0 bg-white shadow-sm rounded-3">
                                    <div class="card-body text-center">
                                        <p class="text-muted mb-1">Rating tutor</p>
                                        <h3 class="m-0">4.9</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kelas" class="classes-section mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <p class="small text-uppercase text-muted mb-1">Kelas pilihan</p>
                <h2 class="fw-semibold mb-0">Program yang siap mendampingimu</h2>
                <p class="text-muted mb-0">Setiap kelas dilengkapi modul digital, rekaman sesi, dan mentor berpengalaman.
                </p>
            </div>
            <a href="#" class="text-decoration-none fw-medium">Lihat katalog lengkap <i
                    class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse ($kelas as $item)
                <div class="col">
                    <article class="border rounded-4 h-100 d-flex flex-column p-3 bg-white shadow-sm">
                        <div class="d-flex justify-content-between mb-2">
                            <span
                                class="badge bg-light text-dark text-uppercase small">{{ $item->jenjang ?? 'Semua jenjang' }}</span>
                            <span class="badge bg-light text-dark small">
                                {{ $item->tersedia_online ? 'Online' : '' }}{{ $item->tersedia_online && $item->tersedia_offline ? ' • ' : '' }}{{ $item->tersedia_offline ? 'Offline' : '' }}
                            </span>
                        </div>
                        <h3 class="h5 mb-2">{{ $item->nama_kelas }}</h3>
                        {{-- <p class="text-muted mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi ?? '-', 120) }}</p> --}}
                        <ul class="list-unstyled mb-3 small text-muted">
                            <li><i class="bx bx-wallet-alt me-1"></i>Rp
                                {{ number_format($item->harga_per_sesi, 0, ',', '.') }} / sesi</li>
                        </ul>
                        <div class="mt-auto d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="text-muted small mb-0">{{ $item->pendaftaran_count ?? 0 }} pendaftar</span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('home.kelas.show', $item) }}" class="btn btn-outline-primary">
                                    Detail Kelas
                                </a>
                                <a href="{{ route('pendaftaran-kelas.create') }}" class="btn btn-primary">
                                    Daftar Sekarang
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col">
                    <p class="text-muted">Belum ada kelas, coba lagi nanti.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section id="fitur" class="features-section">
        <div class="row row-cols-1 row-cols-md-3 g-3">
            <div class="col">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                    <div class="fs-3 text-primary mb-2"><i class="bx bx-support"></i></div>
                    <h4 class="h6">Dukungan tutor 24/7</h4>
                    <p class="small text-muted mb-0">Tim akademik siap bantu atur latihan, evaluasi, dan keluhan.</p>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                    <div class="fs-3 text-primary mb-2"><i class="bx bx-sitemap"></i></div>
                    <h4 class="h6">Platform modern</h4>
                    <p class="small text-muted mb-0">Modul interaktif, rekaman sesi, serta laporan perkembangan.</p>
                </div>
            </div>
            <div class="col">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                    <div class="fs-3 text-primary mb-2"><i class="bx bx-shield"></i></div>
                    <h4 class="h6">Jaminan kualitas</h4>
                    <p class="small text-muted mb-0">Review rutin, rating, dan laporan keberhasilan siswa.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
