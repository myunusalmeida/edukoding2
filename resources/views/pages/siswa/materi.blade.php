@extends('layouts.app')

@section('content')

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h4 class="fw-bold mb-3">Materi Pembelajaran</h4>

            @if ($registrations->isEmpty())
                <p class="text-muted mb-0">Belum ada materi yang tersedia untuk saat ini.</p>
            @else
                <div class="accordion" id="materiAccordion">
                    @foreach ($registrations as $registration)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-{{ $registration->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-{{ $registration->id }}" aria-expanded="false"
                                    aria-controls="collapse-{{ $registration->id }}">
                                    {{ $registration->kelas->nama_kelas ?? 'Kelas' }}
                                    <small class="text-muted ms-3">
                                        {{ $registration->mode ?? 'Mode tidak tersedia' }}
                                    </small>
                                    <span class="badge bg-info text-dark ms-3">
                                        {{ $registration->penugasan->materi->count() }} PDF
                                    </span>
                                </button>
                            </h2>
                            <div id="collapse-{{ $registration->id }}"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading-{{ $registration->id }}"
                                data-bs-parent="#materiAccordion">
                                <div class="accordion-body">
                                    @if ($registration->penugasan->materi->isEmpty())
                                        <p class="text-muted mb-0">Belum ada materi untuk penugasan ini.</p>
                                    @else
                                        <ul class="list-group list-group-flush">
                                            @foreach ($registration->penugasan->materi as $material)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $material->title ?? $material->file_name }}</strong>
                                                        <p class="mb-0 small text-muted">
                                                            {{ $material->file_name }}
                                                            • {{ $material->created_at->format('d M Y H:i') }}
                                                        </p>
                                                    </div>
                                                    <a href="{{ route('siswa.materi.show', $material) }}"
                                                        class="btn btn-sm btn-outline-primary">Buka</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection
