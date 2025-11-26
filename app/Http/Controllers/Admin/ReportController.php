<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKelas;
use App\Models\PeriodePertemuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $kelas = PendaftaranKelas::with(['kelas', 'siswa', 'penugasan.tutor'])
            ->where('status', 'disetujui')
            ->orderBy('id', 'DESC')
            ->get();
        $title = 'Report';
        return view('pages.admin.absensi.index', compact('kelas', 'title'));
    }

    public function show(Request $request, $id)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');

        $kelas = PendaftaranKelas::with([
            'kelas',
            'siswa',
            'penugasan.tutor',
            'penugasan.sesi.absensi'
        ])->findOrFail($id);

        $pertemuan = PeriodePertemuan::where('pendaftaran_id', $id)
            ->with('pendaftaran.penugasan.sesi.absensi')
            ->orderBy('pertemuan_ke', 'ASC')
            ->get();

        $filteredPertemuan = $pertemuan->filter(function ($p) use ($bulan, $tahun) {
            if (! $p->tanggal) {
                return false;
            }

            $tanggal = Carbon::parse($p->tanggal);
            return $tanggal->format('m') == sprintf('%02d', $bulan)
                && $tanggal->format('Y') == $tahun;
        })->map(function ($p) use ($kelas) {
            $sesi = optional($kelas->penugasan?->sesi)->firstWhere('tanggal_sesi', $p->tanggal);
            $p->sesi_cached = $sesi;
            $absensi = optional($sesi)->absensi;
            $status = optional($absensi)->status;
            $p->status = $status;
            $p->gaji = $status === 'hadir' ? (optional($sesi)->gaji ?? 0) : 0;
            return $p;
        })->values();

        $totalGaji = $filteredPertemuan->sum('gaji');

        $title = 'Detail Kelas';
        return view('pages.admin.absensi.show', compact(
            'kelas',
            'pertemuan',
            'filteredPertemuan',
            'title',
            'bulan',
            'tahun',
            'totalGaji'
        ));
    }

    public function detail($kelasId, $pertemuanId)
    {
        $kelas = PendaftaranKelas::with(['kelas', 'siswa', 'penugasan.tutor'])->findOrFail($kelasId);
        $pertemuan = PeriodePertemuan::with(['pendaftaran.penugasan.sesi.absensi'])
            ->findOrFail($pertemuanId);
        $penugasan = optional($pertemuan->pendaftaran)->penugasan ?? $kelas->penugasan;
        $sesi = $penugasan ? $penugasan->sesi->firstWhere('tanggal_sesi', $pertemuan->tanggal) : null;
        $absensi = optional($sesi)->absensi;
        $title = 'Sesi pertemuan';
        return view('pages.admin.absensi.detail', compact('kelas', 'pertemuan', 'sesi', 'absensi', 'title'));
    }
}
