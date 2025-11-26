<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKelas;
use App\Models\PenugasanMengajar;
use App\Models\PeriodePertemuan;
use App\Models\SesiMengajar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    private const DEFAULT_SESSION_DURATION = 60;

    public function index(Request $request)
    {
        $searchBelum = $request->query('belum_search');
        $searchSudah = $request->query('sudah_search');

        $belumDitugaskan = PendaftaranKelas::where('status', 'disetujui')
            ->whereDoesntHave('penugasan')
            ->with(['siswa', 'kelas']);

        if ($searchBelum) {
            $belumDitugaskan->where(function ($query) use ($searchBelum) {
                $query->whereHas('siswa', function ($q) use ($searchBelum) {
                    $q->where('name', 'like', "%{$searchBelum}%");
                })->orWhereHas('kelas', function ($q) use ($searchBelum) {
                    $q->where('nama_kelas', 'like', "%{$searchBelum}%");
                });
            });
        }

        $belumDitugaskan = $belumDitugaskan->get();

        $sudahDitugaskan = PendaftaranKelas::where('status', 'disetujui')
            ->whereHas('penugasan')
            ->with(['siswa', 'kelas', 'penugasan.tutor']);

        if ($searchSudah) {
            $sudahDitugaskan->where(function ($query) use ($searchSudah) {
                $query->whereHas('siswa', function ($q) use ($searchSudah) {
                    $q->where('name', 'like', "%{$searchSudah}%");
                })->orWhereHas('kelas', function ($q) use ($searchSudah) {
                    $q->where('nama_kelas', 'like', "%{$searchSudah}%");
                })->orWhereHas('penugasan.tutor', function ($q) use ($searchSudah) {
                    $q->where('name', 'like', "%{$searchSudah}%");
                });
            });
        }

        $sudahDitugaskan = $sudahDitugaskan->get();

        $namaHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $tutor = User::where('role', 'tutor')->with('ketersediaan')->get();
        $title = 'Penugasan';
        return view('pages.admin.penugasan.index', compact(
            'belumDitugaskan',
            'sudahDitugaskan',
            'namaHari',
            'tutor',
            'searchBelum',
            'searchSudah',
            'title'
        ));
    }

    public function store(Request $request, $pendaftaran_id)
    {
        $request->validate([
            'tutor_id' => 'required'
        ], [
            'tutor_id.required' => 'Tutor wajib diisi'
        ]);

        $pendaftaran = PendaftaranKelas::with('kelas')->findOrFail($pendaftaran_id);

        $penugasan = PenugasanMengajar::create([
            'pendaftaran_id' => $pendaftaran_id,
            'tutor_id' => $request->tutor_id,
            'hari_mengajar' => $pendaftaran->hari_preferensi,
            'jam_mulai' => $pendaftaran->jam_mulai_preferensi,
            'jam_selesai' => Carbon::parse($pendaftaran->jam_mulai_preferensi)->addMinutes(self::DEFAULT_SESSION_DURATION),
            'status' => 'aktif'
        ]);

        $this->generateSesi($penugasan, $pendaftaran);
        return redirect()->back()->with('success', 'Tutor berhasil ditugaskan dan sesi mengajar berhasil dibuat');
    }

    private function generateSesi(PenugasanMengajar $penugasan, PendaftaranKelas $pendaftaran)
    {
        $periode = PeriodePertemuan::where('pendaftaran_id', $pendaftaran->id)->get();

        foreach ($periode as $p) {
            $tanggal = Carbon::parse($p->tanggal);
            $jamMulai = $penugasan->jam_mulai;
            $jamSelesai = Carbon::parse($jamMulai)->addMinutes(self::DEFAULT_SESSION_DURATION)->format('H:i');

            SesiMengajar::create([
                'penugasan_id' => $penugasan->id,
                'tanggal_sesi' => $tanggal,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status' => 'akan_datang'
            ]);
        }
    }
}
