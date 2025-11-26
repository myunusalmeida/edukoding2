@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('kelas.update', $kelas) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_kelas" class="form-label">Nama Kelas</label>
                    <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" id="nama_kelas"
                        name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kelas->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jenjang" class="form-label">Jenjang</label>
                            <input type="text" class="form-control @error('jenjang') is-invalid @enderror" id="jenjang"
                                name="jenjang" value="{{ old('jenjang', $kelas->jenjang) }}">
                            @error('jenjang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="harga_per_sesi" class="form-label">Harga per sesi</label>
                            <input type="number" class="form-control @error('harga_per_sesi') is-invalid @enderror"
                                id="harga_per_sesi" name="harga_per_sesi"
                                value="{{ old('harga_per_sesi', $kelas->harga_per_sesi) }}">
                            @error('harga_per_sesi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-label fw-semibold mb-2">Ketersediaan</div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="tersedia_online"
                            name="tersedia_online"
                            {{ old('tersedia_online', $kelas->tersedia_online) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tersedia_online">
                            Online
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="tersedia_offline"
                            name="tersedia_offline"
                            {{ old('tersedia_offline', $kelas->tersedia_offline) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tersedia_offline">
                            Offline
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Perbarui Kelas</button>
                </div>
            </form>
        </div>
    </div>
@endsection
