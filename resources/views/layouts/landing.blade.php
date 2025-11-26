<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Edukoding'))</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body class="bg-light">
    <div class="landing-shell min-vh-100 d-flex flex-column">
        <header class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/">Edukoding</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav"
                    aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="landingNav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#kelas">Kelas</a></li>
                        <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                        @guest
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                        @else
                            @php
                                $routeDashboard;
                                if (Auth::user()->role == 'admin') {
                                    $routeDashboard = route('admin.dashboard');
                                } elseif (Auth::user()->role == 'tutor') {
                                    $routeDashboard = route('tutor.dashboard');
                                } elseif (Auth::user()->role == 'siswa') {
                                    $routeDashboard = route('siswa.dashboard');
                                }
                            @endphp
                            <li class="nav-item">
                                <a class="nav-link" href="{{ $routeDashboard }}">Dashboard</a>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </header>

        <main class="landing-main container flex-fill py-5">
            @yield('content')
        </main>

        <footer class="bg-white text-center text-muted py-4 mt-auto border-top">
            <p class="mb-0">&copy; {{ date('Y') }} Edukoding. Asah kemampuan, menangkan masa depan.</p>
        </footer>
    </div>
</body>

</html>
