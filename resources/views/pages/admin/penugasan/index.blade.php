@extends('layouts.app')

@section('content')
    @php
        $activeTab = request('tab') ?: (request()->filled('sudah_search') ? 'sudah' : 'belum');
    @endphp

    <h4 class="mb-4">Penugasan Tutor</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            {{-- TABS --}}
            <ul class="nav nav-tabs mb-3" id="penugasanTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'belum' ? 'active' : '' }}" id="belum-tab" data-bs-toggle="tab" data-bs-target="#belum" type="button"
                        role="tab" aria-selected="{{ $activeTab === 'belum' ? 'true' : 'false' }}">
                        Belum Ditugaskan
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'sudah' ? 'active' : '' }}" id="sudah-tab" data-bs-toggle="tab" data-bs-target="#sudah" type="button"
                        role="tab" aria-selected="{{ $activeTab === 'sudah' ? 'true' : 'false' }}">
                        Sudah Ditugaskan
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="penugasanTabsContent">

                {{-- TAB BELUM DITUGASKAN --}}
                <div class="tab-pane fade {{ $activeTab === 'belum' ? 'show active' : '' }}" id="belum" role="tabpanel">
                    <form method="GET" action="{{ route('admin.penugasan.index') }}" class="row g-2 mb-3 align-items-center">
                        <div class="col">
                            <div class="input-group">
                                <input type="search" name="belum_search" class="form-control form-control-sm" placeholder="Cari siswa atau kelas" value="{{ $searchBelum }}">
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Cari</button>
                            </div>
                        </div>
                        <input type="hidden" name="tab" value="belum">
                        @if ($searchSudah)
                            <input type="hidden" name="sudah_search" value="{{ $searchSudah }}">
                        @endif
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Assign Tutor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($belumDitugaskan as $row)
                                    <tr>
                                        <td>
                                            <strong>{{ $row->siswa->name }}</strong><br>
                                            <small>{{ $row->siswa->phone }}</small>
                                        </td>

                                        <td>{{ $row->kelas->nama_kelas }}</td>
                                        <td>{{ $row->hari_preferensi }}</td>
                                        <td>{{ $row->jam_mulai_preferensi }}</td>

                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#tutorReadyModal{{ $row->id }}">
                                                    Lihat Tutor Ready
                                                </button>

                                                <form action="{{ route('admin.penugasan.store', $row->id) }}" method="POST"
                                                    class="d-flex gap-2">
                                                    @csrf

                                                    <select name="tutor_id" class="form-select form-select-sm" required>
                                                        <option value="">Pilih Tutor</option>
                                                        @foreach ($tutor as $t)
                                                            <option value="{{ $t->id }}">
                                                                {{ $t->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <button class="btn btn-primary btn-sm">Assign</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            Tidak ada pendaftaran yang belum ditugaskan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB SUDAH DITUGASKAN --}}
                <div class="tab-pane fade {{ $activeTab === 'sudah' ? 'show active' : '' }}" id="sudah" role="tabpanel">
                    <form method="GET" action="{{ route('admin.penugasan.index') }}" class="row g-2 mb-3 align-items-center">
                        <div class="col">
                            <div class="input-group">
                                <input type="search" name="sudah_search" class="form-control form-control-sm" placeholder="Cari siswa, kelas atau tutor" value="{{ $searchSudah }}">
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Cari</button>
                            </div>
                        </div>
                        <input type="hidden" name="tab" value="sudah">
                        @if ($searchBelum)
                            <input type="hidden" name="belum_search" value="{{ $searchBelum }}">
                        @endif
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Tutor</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($sudahDitugaskan as $row)
                                    <tr>
                                        <td>
                                            <strong>{{ $row->siswa->name }}</strong><br>
                                            <small>{{ $row->siswa->phone }}</small>
                                        </td>

                                        <td>{{ $row->kelas->nama_kelas }}</td>

                                        <td>
                                            <strong>{{ $row->penugasan->tutor->name }}</strong>
                                        </td>

                                        <td>{{ $namaHari[$row->penugasan->hari_mengajar] }}</td>
                                        <td>{{ $row->penugasan->jam_mulai }}</td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada penugasan tutor
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @forelse ($belumDitugaskan as $row)
        <div class="modal fade" id="tutorReadyModal{{ $row->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tutor Ready - {{ $row->hari_preferensi }}
                            ({{ $row->jam_mulai_preferensi }})
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        @php
                            $namaHari = [
                                1 => 'Senin',
                                2 => 'Selasa',
                                3 => 'Rabu',
                                4 => 'Kamis',
                                5 => 'Jumat',
                                6 => 'Sabtu',
                                7 => 'Minggu',
                            ];

                            $sessionDuration = 60;
                            $jamSelesaiPreferensi = \Carbon\Carbon::parse($row->jam_mulai_preferensi)
                                ->addMinutes($sessionDuration)
                                ->format('H:i');
                        @endphp

                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tutor</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($tutor as $t)
                                    @php
                                        // cek apakah tutor ready
                                        $ready = false;
                                        $ketersediaanCocok = null;

                                        foreach ($t->ketersediaan as $k) {
                                            if (
                                                $namaHari[$k->hari] == $row->hari_preferensi &&
                                                $k->jam_mulai == $row->jam_mulai_preferensi
                                            ) {
                                                $ready = true;
                                                $ketersediaanCocok = $k;
                                                break;
                                            }
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $t->name }}</td>

                                        <td>
                                            @if ($ketersediaanCocok)
                                                {{ $namaHari[$ketersediaanCocok->hari] }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($ketersediaanCocok)
                                                {{ $ketersediaanCocok->jam_mulai }} -
                                                {{ $ketersediaanCocok->jam_selesai }}
                                            @else
                                                <span class="text-muted">Tidak tersedia</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($ready)
                                                <span class="badge bg-success">Ready</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Ready</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($ready)
                                                <form action="{{ route('admin.penugasan.store', $row->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <input type="hidden" name="tutor_id" value="{{ $t->id }}">
                                                    <button class="btn btn-primary btn-sm">Assign Tutor</button>
                                                </form>
                                            @else
                                                <button class="btn btn-secondary btn-sm" disabled>Tidak Bisa</button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse
@endsection
