@extends('layouts.app')

@section('content')
    @php
        $hariMap = [
            '0' => 'Minggu',
            '1' => 'Senin',
            '2' => 'Selasa',
            '3' => 'Rabu',
            '4' => 'Kamis',
            '5' => 'Jumat',
            '6' => 'Sabtu',
        ];
    @endphp
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
                <div>
                    <h4 class="fw-bold mb-1">Riwayat Pendaftaran</h4>
                    <p class="text-muted mb-0">Lihat status admin atas permohonan kelas yang kamu kirimkan.</p>
                </div>
                <a href="{{ route('pendaftaran-kelas.create') }}" class="btn btn-primary">
                    Daftar Kelas Baru
                </a>
            </div>

            @if ($pendaftaran->isEmpty())
                <p class="text-muted mb-0">Belum ada pendaftaran. Yuk daftar kelas terbaru!</p>
            @else
                <div class="list-group">
                    @foreach ($pendaftaran as $item)
                        <div class="list-group-item mb-3 shadow-sm">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="mb-1">{{ $item->kelas->nama_kelas ?? 'Kelas tidak tersedia' }}</h5>
                                    <p class="mb-1 small text-muted">
                                            Mode {{ ucfirst($item->mode ?? 'nilai kosong') }} —
                                        Hari preferensi: {{ $hariMap[$item->hari_preferensi] ?? '-' }}
                                        • Jam: {{ $item->jam_mulai_preferensi ?? '-' }}
                                    </p>
                                    <p class="mb-0 small">
                                        Rp. {{ number_format($item->total_biaya ?? 0) }} —
                                        {{ $item->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge
                                            {{ $item->status === 'disetujui' ? 'bg-success' : ($item->status === 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                            </div>

                            @if ($item->status === 'ditolak' && $item->catatan)
                                <div class="mt-3">
                                    <strong class="small text-danger">Catatan Penolakan:</strong>
                                    <p class="mb-0 small text-muted">{{ $item->catatan }}</p>
                                </div>
                            @endif

                            @if ($item->status === 'disetujui' && $item->penugasan)
                                <div class="mt-3 small text-muted">
                                    Penugasan sudah dibuat dan akan segera dijadwalkan oleh tutor.
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
