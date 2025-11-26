<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\PenugasanController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboardController;
use App\Http\Controllers\Tutor\TutorAvailabilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\LaporanController;
use App\Http\Controllers\Siswa\PendaftaranKelasController;
use App\Http\Controllers\Siswa\RaportController as SiswaRaportController;
use App\Http\Controllers\Tutor\AbsensiController;
use App\Http\Controllers\Tutor\JadwalController;
use App\Http\Controllers\Tutor\RaportController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isSiswa;
use App\Http\Middleware\isTutor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('kelas/{kelas}', [HomeController::class, 'show'])->name('home.kelas.show');

Auth::routes();

Route::prefix('admin')->middleware(['auth', isAdmin::class])->group(function () {
    Route::get('/', function () {
        return redirect('admin/dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::resource('tutor', TutorController::class)->parameters(['tutor' => 'tutor']);
    Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa']);

    Route::get('pendaftaran', [PendaftaranController::class, 'index'])->name('admin.pendaftaran.index');
    Route::post('pendaftaran/{id}/approve', [PendaftaranController::class, 'approve'])->name('admin.pendaftaran.approve');
    Route::post('pendaftaran/{id}/reject', [PendaftaranController::class, 'reject'])->name('admin.pendaftaran.reject');

    Route::get('penugasan', [PenugasanController::class, 'index'])->name('admin.penugasan.index');
    Route::post('penugasan/{pendaftaran_id}', [PenugasanController::class, 'store'])->name('admin.penugasan.store');
});

Route::prefix('tutor')->middleware(['auth', isTutor::class])->group(function () {
    Route::get('/', function () {
        return redirect('tutor/dashboard');
    });

    Route::get('/dashboard', [TutorDashboardController::class, 'index'])->name('tutor.dashboard');

    Route::get('ketersediaan-waktu', [TutorAvailabilityController::class, 'index'])->name('tutor.ketersediaan.index');
    Route::get('ketersediaan-waktu/atur', [TutorAvailabilityController::class, 'form'])->name('tutor.ketersediaan.form');
    Route::post('ketersediaan-waktu', [TutorAvailabilityController::class, 'store'])->name('tutor.ketersediaan.store');

    Route::get('absensi', [AbsensiController::class, 'index'])->name('tutor.absensi.index');
    Route::get('absensi/{sesi}', [AbsensiController::class, 'create'])->name('tutor.absensi.create');
    Route::post('absensi/{sesi}', [AbsensiController::class, 'store'])->name('tutor.absensi.store');

    Route::get('jadwal', [JadwalController::class, 'index'])->name('tutor.jadwal.index');

    Route::resource('raport', RaportController::class)->except(['edit', 'update']);
});

Route::prefix('siswa')->middleware(['auth', isSiswa::class])->group(function () {
    Route::get('/', function () {
        return redirect('siswa/dashboard');
    });

    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');

    Route::resource('pendaftaran-kelas', PendaftaranKelasController::class)->only(['create', 'store']);

    Route::get('laporan', [LaporanController::class, 'index'])->name('siswa.laporan.index');
    Route::get('laporan/{absensi}', [LaporanController::class, 'show'])->name('siswa.laporan.show');

    Route::get('raport', [SiswaRaportController::class, 'index'])->name('siswa.raport.index');
    Route::get('raport/{id}', [SiswaRaportController::class, 'show'])->name('siswa.raport.show');
});
