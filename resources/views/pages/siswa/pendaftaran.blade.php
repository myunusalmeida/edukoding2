@extends('layouts.app')
@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('pendaftaran-kelas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Kelas</label>
                    <select name="kelas_id" class="form-control" id="kelasSelect" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" data-harga="{{ $k->harga_per_sesi }}">
                                {{ $k->nama_kelas }} (12 Sesi) - Rp. {{ number_format($k->harga_per_sesi) }}/sesi
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mode Belajar</label>
                    <select name="mode" class="form-control" required>
                        <option value="">-- Pilih Mode --</option>
                        <option value="online">Online</option>
                        <option value="offline">Offline</option>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Hari Preferensi</label>
                        <select name="hari_preferensi" class="form-control" required>
                            <option value="">-- Pilih Hari --</option>
                            <option value="1">Senin</option>
                            <option value="2">Selasa</option>
                            <option value="3">Rabu</option>
                            <option value="4">Kamis</option>
                            <option value="5">Jumat</option>
                            <option value="6">Sabtu</option>
                            <option value="0">Minggu</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jam Mulai</label>
                        <select name="jam_mulai_preferensi" class="form-control" required>
                            <option value="">-- Pilih Jam --</option>

                            @php
                                $start = 7;
                                $end = 20;
                            @endphp

                            @for ($h = $start; $h < $end; $h++)
                                @php
                                    $jamMulai = sprintf('%02d:00', $h);
                                    $jamSelesai = sprintf('%02d:00', $h + 1);
                                @endphp
                                <option value="{{ $jamMulai }}">
                                    {{ $jamMulai }} - {{ $jamSelesai }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <p class="mb-2">Pembayaran</p>
                    <div class="card border">
                        <div class="card-body">
                            <p class="mb-3">
                                Pembayaran dilakukan dengan transfer ke rek BCA: 01012005 a.n PT BIT House
                            </p>
                            <p class="mb-2 fw-semibold">Total Pembayaran: <span id="total">Rp. 0</span></p>
                            <label class="form-label">Upload Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG (max 2MB)</small>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary" type="submit">Daftar Sekarang</button>
            </form>
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
        document.getElementById('kelasSelect').addEventListener('change', function() {
            let harga = this.options[this.selectedIndex].getAttribute('data-harga');

            if (!harga) {
                document.getElementById('total').textContent = 'Rp. 0';
                return;
            }

            let total = harga * 12;
            let formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            });

            document.getElementById('total').textContent = formatter.format(total);
        })
    </script>
@endpush
