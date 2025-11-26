@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('tutor.ketersediaan.store') }}" method="POST">
                @csrf

                {{-- hari --}}
                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-control" required>
                        <option value="">-- Pilih Hari --</option>
                        <option value="1">Senin</option>
                        <option value="2">Selasa</option>
                        <option value="3">Rabu</option>
                        <option value="4">Kamis</option>
                        <option value="5">Jumat</option>
                        <option value="6">Sabtu</option>
                        <option value="7">Minggu</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Slot Waktu</label>

                    <div class="row">
                        @foreach ($slots as $slot)
                            @php
                                $value = $slot['start'] . ' - ' . $slot['end'];
                                $checked = $selected
                                    ->where('jam_mulai', $slot['start'])
                                    ->where('jam_selesai', $slot['end'])
                                    ->isNotEmpty();
                            @endphp

                            <div class="col-md-3 mb-2">
                                <div class="form-check border rounded p-2">
                                    <input class="form-check-input" type="checkbox" name="slot[]"
                                        id="slot_{{ $slot['start'] }}" value="{{ $value }}"
                                        {{ $checked ? 'checked' : '' }}>

                                    <label class="form-check-label" for="slot_{{ $slot['start'] }}">
                                        {{ $slot['start'] }} - {{ $slot['end'] }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('tutor.ketersediaan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
