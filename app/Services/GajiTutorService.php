<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\DetailGajiTutor;
use App\Models\GajiTutor;
use App\Models\TarifTutor;

class GajiTutorService
{
    public function genereate(int $tutorId, int $bulan, int $tahun)
    {
        $tarifOffline = TarifTutor::where('tipe', 'offline')->value('nominal');
        $tarifOnline = Tariftutor::where('tipe', 'online')->value('nominal');

        $absensi = Absensi::with(['sesi.penugasan.pendaftaran'])
            ->where('tutor_id', $tutorId)
            ->where('status', 'hadir')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->get();

        if ($absensi->isEmpty()) {
            return null; // tidak ada sesi
        }

        $gaji = GajiTutor::create([
            'tutor' => $tutorId,
            'total_sesi' => $absensi->count(),
            'total_gaji' => 0,
            'bulan' => $bulan,
            'tahun' => $tahun
        ]);

        $total = 0;

        foreach ($absensi as $a) {
            $mode = $a->sesi->penugasan->pendaftaran->mode;

            $nominal = $mode == 'offline' ? $tarifOffline : $tarifOnline;

            DetailGajiTutor::create([
                'gaji_id' => $gaji->id,
                'sesi_id' => $a->sesi_id,
                'nominal' => $nominal,
                'tipe' => 'sesi',
                'keterangan' => 'Sesi reguler ' . ucfirst($mode)
            ]);

            $total += $nominal;
        }

        $gaji->update(['total_gaji' => $total]);
        return $gaji;
    }

    public function tambahKelasTambahan(int $gajiId, int $nominal = null, string $keterangan = null)
    {
        $nominal = $nominal ?? TarifTutor::where('tipe', 'tambahan')->value('nominal');

        return DetailGajiTutor::create([
            'gaji_id' => $gajiId,
            'sesi_id' => null,
            'nonimal' => $nominal,
            'tipe' => 'tambahan',
            'keterangan' => $keterangan ?? 'Kelas tambahan'
        ]);
    }
}
