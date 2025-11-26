@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if ($raport->isEmpty())
                <p class="text-muted">Belum ada raport.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kelas</th>
                                <th>Tutor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($raport as $r)
                                <tr>
                                    {{-- <td>{{ $r->pertemuan_ke }}</td> --}}
                                    <td>{{ $r->pendaftaran->kelas->nama_kelas }}</td>
                                    <td>{{ $r->pendaftaran->penugasan->tutor->name }}</td>
                                    <td>
                                        <a href="{{ route('siswa.raport.show', $r->id) }}" class="btn btn-sm btn-info">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
@endsection
