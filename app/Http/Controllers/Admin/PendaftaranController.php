<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKelas;
use App\Models\PeriodePertemuan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaranPending = PendaftaranKelas::with(['siswa', 'kelas'])
            ->where('status', 'pending')
            ->latest()
            ->get();
        $pendaftaranDitolak = PendaftaranKelas::with(['siswa', 'kelas'])
            ->where('status', 'ditolak')
            ->latest()
            ->get();

        $title = 'Pendaftaran';
        return view('pages.admin.pendaftaran.index', compact('pendaftaranPending', 'pendaftaranDitolak', 'title'));
    }

    public function approve($id)
    {
        $data = PendaftaranKelas::findOrFail($id);
        $data->update([
            'status' => 'disetujui'
        ]);

        $this->generatePeriode($data);
        return redirect()->back()->with('success', 'Pendaftaran berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        PendaftaranKelas::findOrFail($id)
            ->update([
                'status' => 'ditolak',
                'catatan' => $request->catatan,
            ]);
        return redirect()->back()->with('success', 'Pendaftaran berhasil disetujui');
    }

    private function generatePeriode(PendaftaranKelas $pendaftaran)
    {
        $hariPreferensi = $pendaftaran->hari_preferensi;
        $jamPreferensi = $pendaftaran->jam_mulai_preferensi;

        $days = [
            1 => Carbon::MONDAY,
            2 => Carbon::TUESDAY,
            3 => Carbon::WEDNESDAY,
            4 => Carbon::THURSDAY,
            5 => Carbon::FRIDAY,
            6 => Carbon::SATURDAY,
            7 => Carbon::SUNDAY,
        ];

        if (!isset($days[$hariPreferensi])) {
            return;
        }

        $targetDay = $days[$hariPreferensi];

        $tanggalMulai = Carbon::now()->startOfDay();

        while ($tanggalMulai->dayOfWeek !== $targetDay) {
            $tanggalMulai->addDay();
        }

        $tanggalMulai->setTimeFromTimeString($jamPreferensi);
        for ($i = 1; $i <= 12; $i++) {
            PeriodePertemuan::create([
                'pendaftaran_id' => $pendaftaran->id,
                'pertemuan_ke' => $i,
                'tanggal' => $tanggalMulai->copy()->addWeeks($i - 1),
                'status' => 'belum'
            ]);
        }
    }
}
