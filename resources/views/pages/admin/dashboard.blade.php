@extends('layouts.app')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Tutor Aktif</h5>
                    <p class="card-text display-6 fw-bold mb-2">{{ $jumlahTutorAktif }}</p>
                    <p class="text-muted mb-0">Jumlah tutor aktif</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Tutor Pending</h5>
                    <p class="card-text display-6 fw-bold mb-2">{{ $jumlahTutorPending }}</p>
                    <p class="text-muted mb-0">Jumlah tutor perlu diperhatikan</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Siswa</h5>
                    <p class="card-text display-6 fw-bold mb-2">{{ $jumlahSiswa }}</p>
                    <p class="text-muted mb-0">Jumlah semua siswa</p>
                </div>
            </div>
        </div>
    </div>
@endsection
