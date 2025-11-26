@extends('layouts.app')
@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('raport.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Pendaftaran</label>
                    <select name="pendaftaran_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($pendaftaran as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->siswa->name }} — {{ $p->kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('pendaftaran_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai</label>
                    <input type="number" name="nilai" class="form-control @error('nilai') @enderror"
                        value="{{ old('nilai') }}" min="0" max="100" required>
                    @error('nilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Catatan Tutor</label>
                    <textarea name="catatan_tutor" class="form-control" rows="4"></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('raport.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Raport</button>
                </div>
            </form>
        </div>
    </div>
@endsection
