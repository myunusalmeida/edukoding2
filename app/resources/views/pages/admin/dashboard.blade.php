@extends('layouts.app')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Sesi Hari Ini</h5>
                    <p class="card-text display-6 fw-bold mb-2">28</p>
                    <p class="text-muted mb-0">Terschedule untuk seluruh tutor</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Tutor Aktif</h5>
                    <p class="card-text display-6 fw-bold mb-2">42</p>
                    <p class="text-muted mb-0">Dalam 7 hari terakhir</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0" style="background:#f1f5f9;">
                <div class="card-body">
                    <h5 class="card-title">Pendapatan Pending</h5>
                    <p class="card-text display-6 fw-bold mb-2">Rp 18.3J</p>
                    <p class="text-muted mb-0">Menunggu verifikasi transfer</p>
                </div>
            </div>
        </div>
    </div>
@endsection
