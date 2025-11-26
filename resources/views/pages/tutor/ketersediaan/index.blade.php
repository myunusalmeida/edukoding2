@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Ketersediaan Mengajar</h4>
        <a href="{{ route('tutor.ketersediaan.form') }}" class="btn btn-primary">
            Atur Kertersediaan
        </a>
    </div>
    <div class="mt-4">
        @if ($ketersediaan->isEmpty())
            <div class="alert alert-info">
                Kamu belum mengatur jam ketersediaan sama sekali.
            </div>
        @else
            @foreach ($ketersediaan as $hari => $slotList)
                <div class="card shadow-sm border mb-3">
                    <div class="card-header">
                        <h5>{{ $namaHari[$hari] }}</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($slotList as $slot)
                            <span class="badge bg-secondary me-1 mb-1">
                                {{ $slot->jam_mulai }} - {{ $slot->jam_selesai }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
