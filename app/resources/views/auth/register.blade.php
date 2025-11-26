@extends('layouts.auth')

@section('content')
    <div class="auth-card">
        <div class="auth-header">
            <h1>{{ __('Register') }}</h1>
            <p class="auth-subtitle">Buat akun baru untuk mengatur sesi belajar kamu bersama tutor Junia.</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input id="name" type="text"
                    class="form-control @error('name') is-invalid @enderror" name="name"
                    value="{{ old('name') }}" required autocomplete="name" autofocus>

                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">{{ __('Username') }}</label>
                <input id="username" type="text"
                    class="form-control @error('username') is-invalid @enderror" name="username"
                    value="{{ old('username') }}" required autocomplete="username">

                @error('username')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Daftar sebagai</label>
                <select id="role"
                    class="form-control @error('role') is-invalid @enderror" name="role" required>
                    <option value="siswa" {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="tutor" {{ old('role') === 'tutor' ? 'selected' : '' }}>Tutor</option>
                </select>
                <small class="form-text text-muted">Tutor harus melalui proses verifikasi admin sebelum aktif.</small>

                @error('role')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Nomor HP</label>
                <input id="phone" type="tel"
                    class="form-control @error('phone') is-invalid @enderror" name="phone"
                    value="{{ old('phone') }}" required autocomplete="tel">
                <small class="form-text text-muted">Gunakan nomor yang mudah dihubungi.</small>

                @error('phone')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input id="alamat" type="text"
                    class="form-control @error('alamat') is-invalid @enderror" name="alamat"
                    value="{{ old('alamat') }}" required>

                @error('alamat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input id="tanggal_lahir" type="date"
                    class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir') }}" required>

                @error('tanggal_lahir')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password"
                    class="form-control @error('password') is-invalid @enderror" name="password"
                    required autocomplete="new-password">

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                    required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                {{ __('Register') }}
            </button>
        </form>

        <p class="auth-note">
            Sudah punya akun?
            <a class="auth-link" href="{{ route('login') }}">{{ __('Login') }}</a>
        </p>
    </div>
@endsection
