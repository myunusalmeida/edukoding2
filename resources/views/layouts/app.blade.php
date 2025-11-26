<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <div id="app" class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                Edukoding
            </div>

            <nav class="admin-nav">
                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="bx bxs-dashboard"></i> Dashboard
                    </a>
                    <a href="{{ route('kelas.index') }}" class="{{ request()->is('admin/kelas*') ? 'active' : '' }}">
                        <i class='bx bx-objects-horizontal-right'></i> Kelas
                    </a>
                    <a href="{{ route('tutor.index') }}" class="{{ request()->is('admin/tutor*') ? 'active' : '' }}">
                        <i class='bx bxs-user-pin'></i> Tutor
                    </a>
                    <a href="{{ route('siswa.index') }}" class="{{ request()->is('admin/siswa*') ? 'active' : '' }}">
                        <i class='bx bxs-user-pin'></i> Siswa
                    </a>
                    <a href="{{ route('admin.pendaftaran.index') }}"
                        class="{{ request()->is('admin/pendaftaran*') ? 'active' : '' }}">
                        <i class='bx bxs-edit'></i> Pendaftaran Pending
                    </a>
                    <a href="{{ route('admin.penugasan.index') }}"
                        class="{{ request()->is('admin/penugasan*') ? 'active' : '' }}">
                        <i class='bx bxs-edit'></i> Penugasan
                    </a>
                    <a href="{{ route('admin.laporan') }}"
                        class="{{ request()->is('tutor/laporan*') ? 'active' : '' }}">
                        <i class="bx bxs-file"></i> Laporan
                    </a>
                @elseif (Auth::user()->role === 'tutor')
                    <a href="{{ route('tutor.dashboard') }}"
                        class="{{ request()->is('tutor/dashboard') ? 'active' : '' }}">
                        <i class="bx bxs-dashboard"></i> Dashboard
                    </a>
                    <a href="{{ route('tutor.profile.edit') }}"
                        class="{{ request()->is('tutor/profil*') ? 'active' : '' }}">
                        <i class="bx bxs-user-pin"></i> Profil
                    </a>
                    <a href="{{ route('tutor.ketersediaan.index') }}"
                        class="{{ request()->is('tutor/ketersediaan-waktu') ? 'active' : '' }}">
                        <i class="bx bxs-time"></i> Ketersediaan Waktu
                    </a>
                    <a href="{{ route('tutor.jadwal.index') }}"
                        class="{{ request()->is('tutor/jadwal*') ? 'active' : '' }}">
                        <i class="bx bxs-time"></i> Jadwal
                    </a>
                    <a href="{{ route('tutor.materi.index') }}"
                        class="{{ request()->is('tutor/materi-pembelajaran*') ? 'active' : '' }}">
                        <i class="bx bxs-book"></i> Materi Pembelajaran
                    </a>
                    <a href="{{ route('tutor.absensi.index') }}"
                        class="{{ request()->is('tutor/absensi*') ? 'active' : '' }}">
                        <i class="bx bxs-time"></i> Absensi
                    </a>
                    <a href="{{ route('tutor.siswa.index') }}"
                        class="{{ request()->is('tutor/siswa') ? 'active' : '' }}">
                        <i class="bx bxs-user"></i> Murid Saya
                    </a>
                    <a href="{{ route('tutor.sertifikat.index') }}"
                        class="{{ request()->is('tutor/sertifikat*') ? 'active' : '' }}">
                        <i class='bx bxs-user-pin'></i> Upload Sertifikat
                    </a>
                    <a href="{{ route('raport.index') }}"
                        class="{{ request()->is('tutor/raport*') ? 'active' : '' }}">
                        <i class="bx bxs-file"></i> Raport
                    </a>
                @elseif(Auth::user()->role == 'siswa')
                    <a href="{{ route('siswa.dashboard') }}"
                        class="{{ request()->is('siswa/dashboard') ? 'active' : '' }}">
                        <i class="bx bxs-dashboard"></i> Dashboard
                    </a>
                    <a href="{{ route('siswa.profile.edit') }}"
                        class="{{ request()->is('siswa/profil*') ? 'active' : '' }}">
                        <i class="bx bxs-user-pin"></i> Profil
                    </a>
                    <a href="{{ route('pendaftaran-kelas.index') }}"
                        class="{{ request()->is('siswa/pendaftaran-kelas*') ? 'active' : '' }}">
                        <i class="bx bxs-edit"></i> Kelas
                    </a>
                    <a href="{{ route('siswa.materi.index') }}"
                        class="{{ request()->is('siswa/materi-pembelajaran*') ? 'active' : '' }}">
                        <i class="bx bxs-book"></i> Materi
                    </a>
                    <a href="{{ route('siswa.laporan.index') }}"
                        class="{{ request()->is('siswa/laporan*') ? 'active' : '' }}">
                        <i class='bx bxs-bar-chart-alt-2'></i> Laporan
                    </a>
                    <a href="{{ route('siswa.raport.index') }}"
                        class="{{ request()->is('siswa/raport*') ? 'active' : '' }}">
                        <i class="bx bxs-file"></i> Raport
                    </a>
                    <a href="{{ route('siswa.sertifikat.index') }}"
                        class="{{ request()->is('siswa/sertifikat*') ? 'active' : '' }}">
                        <i class="bx bxs-user-pin"></i> Sertifikat
                    </a>
                @endif


                <a href="{{ route('logout') }}" class="mt-5"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class='bx bxs-log-out'></i> Log Out
                </a>
            </nav>
        </aside>

        <div class="admin-content-area">
            <header class="admin-header">
                <div class="d-flex align-items-center gap-2">
                    <button class="admin-mobile-menu" id="adminMobileToggle" aria-label="Toggle sidebar">
                        <i class='bx bx-menu'></i>
                    </button>
                    <div class="header-title">
                        <h1>{{ $title }}</h1>
                    </div>
                </div>
                <div class="header-actions">
                    <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                </div>
            </header>

            <main class="admin-main-content">
                @if (session('success'))
                    <div class="alert alert-success shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
        <div class="admin-mobile-overlay" id="adminMobileOverlay" aria-hidden="true"></div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const shell = document.querySelector("#app");
            const toggle = document.getElementById("adminMobileToggle");
            const overlay = document.getElementById("adminMobileOverlay");
            const links = document.querySelectorAll(".admin-nav a");

            if (!shell) {
                return;
            }

            const closeSidebar = () => shell.classList.remove("sidebar-open");

            toggle?.addEventListener("click", function() {
                shell.classList.toggle("sidebar-open");
            });

            overlay?.addEventListener("click", closeSidebar);

            links.forEach((link) => link.addEventListener("click", closeSidebar));
        });
    </script>
    @stack('addon-script')
</body>

</html>
