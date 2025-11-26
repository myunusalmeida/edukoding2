<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\PenugasanController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboardController;
use App\Http\Controllers\Tutor\ProfileController as TutorProfileController;
use App\Http\Controllers\Tutor\LearningMaterialController;
use App\Http\Controllers\Tutor\SertifikatController;
use App\Http\Controllers\Tutor\StudentController;
use App\Http\Controllers\Tutor\TutorAvailabilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\LearningMaterialController as SiswaLearningMaterialController;
use App\Http\Controllers\Siswa\LaporanController;
use App\Http\Controllers\Siswa\PendaftaranKelasController;
use App\Http\Controllers\Siswa\ProfileController;
use App\Http\Controllers\Siswa\RaportController as SiswaRaportController;
use App\Http\Controllers\Siswa\SertifikatController as SiswaSertifikatController;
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

    Route::get('laporan', [ReportController::class, 'index'])->name('admin.laporan');
    Route::get('laporan/{id}/absensi', [ReportController::class, 'show'])->name('admin.laporan.show');
    Route::get('laporan/{id}/absensi/{pertemuanId}', [ReportController::class, 'detail'])->name('admin.laporan.detail');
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

    Route::get('profil', [TutorProfileController::class, 'edit'])->name('tutor.profile.edit');
    Route::put('profil', [TutorProfileController::class, 'update'])->name('tutor.profile.update');

    Route::get('materi-pembelajaran', [LearningMaterialController::class, 'index'])->name('tutor.materi.index');
    Route::post('materi-pembelajaran', [LearningMaterialController::class, 'store'])->name('tutor.materi.store');

    Route::get('sertifikat', [SertifikatController::class, 'index'])->name('tutor.sertifikat.index');
    Route::post('sertifikat', [SertifikatController::class, 'store'])->name('tutor.sertifikat.store');

    Route::resource('raport', RaportController::class)->except(['edit', 'update']);
    Route::get('siswa', [StudentController::class, 'index'])->name('tutor.siswa.index');
});

Route::prefix('siswa')->middleware(['auth', isSiswa::class])->group(function () {
    Route::get('/', function () {
        return redirect('siswa/dashboard');
    });

    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');

    Route::get('profil', [ProfileController::class, 'edit'])->name('siswa.profile.edit');
    Route::put('profil', [ProfileController::class, 'update'])->name('siswa.profile.update');

    Route::get('materi-pembelajaran', [SiswaLearningMaterialController::class, 'index'])->name('siswa.materi.index');
    Route::get('materi-pembelajaran/{material}', [SiswaLearningMaterialController::class, 'show'])->name('siswa.materi.show');

    Route::resource('pendaftaran-kelas', PendaftaranKelasController::class)->only(['index', 'create', 'store']);

    Route::get('laporan', [LaporanController::class, 'index'])->name('siswa.laporan.index');
    Route::get('laporan/{absensi}', [LaporanController::class, 'show'])->name('siswa.laporan.show');

    Route::get('sertifikat', [SiswaSertifikatController::class, 'index'])->name('siswa.sertifikat.index');

    Route::get('raport', [SiswaRaportController::class, 'index'])->name('siswa.raport.index');
    Route::get('raport/{id}', [SiswaRaportController::class, 'show'])->name('siswa.raport.show');
});
