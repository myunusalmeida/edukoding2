<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\SesiMengajar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index(Request $req)
    {
        $tutorId = Auth::user()->id;

        $bulan = $req->bulan ?? Carbon::now()->format('m');
        $tahun = $req->tahun ?? Carbon::now()->format('Y');

        // Ambil absensi berdasarkan tutor dan filter bulan
        $absensi = Absensi::where('tutor_id', $tutorId)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->with(['sesi.penugasan.pendaftaran.siswa', 'sesi.penugasan.pendaftaran.kelas'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Hitung total gaji bulan tersebut
        $totalGaji = $absensi->filter(fn ($a) => $a->status === 'hadir')->sum(function ($a) {
            return $a->sesi->gaji ?? 0;
        });

        $title = "Absensi dan Gaji";

        return view('pages.tutor.absensi.index', compact(
            'title',
            'absensi',
            'bulan',
            'tahun',
            'totalGaji'
        ));
    }

    public function create(SesiMengajar $sesi)
    {
        // pastikan tutor hanya bisa absen pada sesi miliknya
        if ($sesi->penugasan->tutor_id !== Auth::user()->id) {
            abort(403, 'Anda tidak memiliki akses ke sesi ini');
        }

        $title = "Absensi Mengajar";

        return view('pages.tutor.absensi.create', compact('sesi', 'title'));
    }


    public function store(Request $request, SesiMengajar $sesi)
    {
        // Validate input
        $request->validate([
            'bukti_foto' => 'required|image|max:2048',
            'catatan'    => 'nullable|string|max:255',
            'tanggal_sesi' => 'required|date',
            'jam_mulai'    => 'required',
            'jam_selesai'  => 'required',
        ]);

        $oldTanggal = $sesi->tanggal_sesi;
        $sesi->loadMissing('penugasan.pendaftaran');

        // Cegah absensi ganda
        if ($sesi->absensi) {
            return back()->with('error', 'Anda sudah melakukan absensi.');
        }

        // $jamMulai = Carbon::createFromFormat('H:i', $request->jam_mulai);
        // $jamSelesai = Carbon::createFromFormat('H:i', $request->jam_selesai);

        // if ($jamSelesai->lte($jamMulai)) {
        //     return back()->withInput()->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        // }

        $sesi->update([
            'tanggal_sesi' => $request->tanggal_sesi,
            'jam_mulai'    => $request->jam_mulai,
            'jam_selesai'  => $request->jam_selesai,
        ]);

        // Upload foto bukti
        $foto = $request->file('bukti_foto')->store('absensi', 'public');

        // Buat absensi
        Absensi::create([
            'sesi_id'   => $sesi->id,
            'tutor_id'  => Auth::user()->id,
            'siswa_id'  => $sesi->penugasan->pendaftaran->siswa_id,
            'status'    => 'hadir',
            'bukti_foto' => $foto,
            'catatan'   => $request->catatan,
        ]);

        // Update sesi → selesai
        $sesi->update([
            'status' => 'selesai'
        ]);

        $pendaftaran = $sesi->penugasan->pendaftaran;
        if ($pendaftaran) {
            $periodePertemuan = $pendaftaran->periode()
                ->whereDate('tanggal', $oldTanggal)
                ->first();

            if ($periodePertemuan) {
                $periodePertemuan->update([
                    'tanggal' => $request->tanggal_sesi,
                    'status'  => 'selesai',
                ]);
            }
        }

        return redirect()->route('tutor.dashboard')->with('success', 'Absensi berhasil dicatat');
    }
}
