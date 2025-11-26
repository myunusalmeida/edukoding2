@extends('layouts.app')

@section('content')
    <h4 class="mb-4">{{ $title }}</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <p class="text-muted">Silakan isi absensi untuk sesi berikut:</p>

            <div class="mb-3">
                <strong>Siswa:</strong> {{ $sesi->penugasan->pendaftaran->siswa->name }} <br>
                <strong>Kelas:</strong> {{ $sesi->penugasan->pendaftaran->kelas->nama_kelas }} <br>
                <strong>Waktu:</strong>
                {{ \Carbon\Carbon::parse($sesi->tanggal_sesi)->format('d M Y') }} •
                {{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}
            </div>

            <form action="{{ route('tutor.absensi.store', $sesi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label"><strong>Perbarui Jadwal (opsional)</strong></label>
                    <p class="text-muted small mb-2">Isi ulang tanggal atau jam sesi jika jadwalnya berubah sebelum Anda mengabsen.</p>
                    <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Sesi</label>
                        <input
                            type="date"
                            name="tanggal_sesi"
                            class="form-control"
                            value="{{ old('tanggal_sesi', $sesi->tanggal_sesi) }}"
                            required
                        >
                        @error('tanggal_sesi')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam Mulai</label>
                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control"
                            value="{{ old('jam_mulai', $sesi->jam_mulai) }}"
                            required
                        >
                        @error('jam_mulai')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam Selesai</label>
                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control"
                            value="{{ old('jam_selesai', $sesi->jam_selesai) }}"
                            required
                        >
                        @error('jam_selesai')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bukti Foto <span class="text-danger">*</span></label>
                    <input type="file" name="bukti_foto" class="form-control" required>
                    @error('bukti_foto')
                        <div class="form-text text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3"></textarea>
                    @error('catatan')
                        <div class="form-text text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-success">Submit Absensi</button>
            </form>

        </div>
    </div>
@endsection
