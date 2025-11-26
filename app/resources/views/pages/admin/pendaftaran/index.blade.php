@extends('layouts.app')

@section('content')
    <h4 class="mb-4">Daftar Pendaftaran</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <ul class="nav nav-tabs mb-3" id="pendaftaranTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending"
                        type="button" role="tab" aria-controls="pending" aria-selected="true">
                        Pending
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ditolak-tab" data-bs-toggle="tab" data-bs-target="#ditolak"
                        type="button" role="tab" aria-controls="ditolak" aria-selected="false">
                        Ditolak
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="pendaftaranTabsContent">
                <div class="tab-pane fade show active" id="pending" role="tabpanel" aria-labelledby="pending-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    <th>Preferensi</th>
                                    <th>Total Biaya</th>
                                    <th>Bukti</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendaftaranPending as $row)
                                    <tr>
                                        <td>
                                            <strong>{{ $row->siswa->name }}</strong><br>
                                            <small>{{ $row->siswa->phone }}</small>
                                        </td>
                                        <td>{{ $row->kelas->nama_kelas }}</td>
                                        <td>
                                            <span class="badge bg-warning">Pending</span>
                                        </td>
                                        <td>
                                            Hari: <strong>{{ $row->hari_preferensi }}</strong><br>
                                            Jam: {{ $row->jam_mulai_preferensi }}
                                        </td>
                                        <td>Rp. {{ number_format($row->total_biaya) }}</td>
                                        <td>
                                            @if ($row->bukti_pembayaran)
                                                <a href="{{ asset('storage/' . $row->bukti_pembayaran) }}" target="_blank"
                                                    rel="noopener noreferrer">
                                                    <img src="{{ asset('storage/' . $row->bukti_pembayaran) }}"
                                                        alt="{{ $row->id }}" class="img-thumbnail"
                                                        style="width: 60px; height: 60px; object-fit: cover">
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <form action="{{ route('admin.pendaftaran.approve', $row->id) }}"
                                                    method="post">
                                                    @csrf
                                                    <button class="btn btn-success" type="submit">Approve</button>
                                                </form>
                                                <button class="btn btn-danger" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#modalReject{{ $row->id }}">
                                                    Tolak
                                                </button>

                                                <div class="modal fade" id="modalReject{{ $row->id }}">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('admin.pendaftaran.reject', $row->id) }}"
                                                            method="post">
                                                            @csrf
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Tolak Pendaftaran</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    <label>Catatan (opsional)</label>
                                                                    <textarea name="catatan" class="form-control" rows="3"></textarea>
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-danger">Tolak</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada pendaftaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="ditolak" role="tabpanel" aria-labelledby="ditolak-tab">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    <th>Preferensi</th>
                                    <th>Total Biaya</th>
                                    <th>Bukti</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendaftaranDitolak as $row)
                                    <tr>
                                        <td>
                                            <strong>{{ $row->siswa->name }}</strong><br>
                                            <small>{{ $row->siswa->phone }}</small>
                                        </td>
                                        <td>{{ $row->kelas->nama_kelas }}</td>
                                        <td>
                                            <span class="badge bg-danger">Ditolak</span>
                                        </td>
                                        <td>
                                            Hari: <strong>{{ $row->hari_preferensi }}</strong><br>
                                            Jam: {{ $row->jam_mulai_preferensi }}
                                        </td>
                                        <td>Rp. {{ number_format($row->total_biaya) }}</td>
                                        <td>
                                            @if ($row->bukti_pembayaran)
                                                <a href="{{ asset('storage/' . $row->bukti_pembayaran) }}" target="_blank"
                                                    rel="noopener noreferrer">
                                                    <img src="{{ asset('storage/' . $row->bukti_pembayaran) }}"
                                                        alt="{{ $row->id }}" class="img-thumbnail"
                                                        style="width: 60px; height: 60px; object-fit: cover">
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td>{{ $row->catatan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada pendaftaran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
