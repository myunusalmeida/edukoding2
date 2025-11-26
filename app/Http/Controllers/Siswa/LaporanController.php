<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        $siswaId = Auth::user()->id;

        // Ambil semua absensi siswa
        $laporan = Absensi::where('siswa_id', $siswaId)
            ->with([
                'sesi.penugasan.pendaftaran.kelas',
                'sesi.penugasan.tutor',
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $title = "Laporan Pertemuan";

        return view('pages.siswa.laporan.index', compact('laporan', 'title'));
    }

    public function show(Absensi $absensi)
    {
        // pastikan laporan ini milik siswa yang login
        if ($absensi->siswa_id !== Auth::user()->id) {
            return redirect()->route('siswa.dashboard');
        }

        $sesi = $absensi->sesi;
        $pendaftaran = $sesi->penugasan->pendaftaran;

        $title = "Detail Laporan";

        // Cari pertemuan ke berapa
        $pertemuan = $pendaftaran->periode()
            ->whereDate('tanggal', $sesi->tanggal_sesi)
            ->first()
            ->pertemuan_ke ?? '-';

        return view('pages.siswa.laporan.show', compact(
            'title',
            'absensi',
            'sesi',
            'pendaftaran',
            'pertemuan'
        ));
    }
}
