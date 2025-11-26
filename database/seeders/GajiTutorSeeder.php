<?php

namespace Database\Seeders;

use App\Models\DetailGajiTutor;
use App\Models\GajiTutor;
use App\Models\SesiMengajar;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GajiTutorSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $sesiSelesai = SesiMengajar::with(['penugasan'])->where('status', 'selesai')->get();

        if ($sesiSelesai->isEmpty()) {
            $this->command->warn('Tidak ada sesi selesai untuk menghitung gaji.');
            return;
        }

        $sessionsByTutor = $sesiSelesai->groupBy(fn ($sesi) => $sesi->penugasan->tutor_id);
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        foreach ($sessionsByTutor as $tutorId => $sessions) {
            $totalNominal = $sessions->sum(fn ($sesi) => $sesi->gaji ?? 0);

            $gaji = GajiTutor::updateOrCreate(
                [
                    'tutor_id' => $tutorId,
                    'bulan'    => $bulan,
                    'tahun'    => $tahun,
                ],
                [
                    'total_sesi' => $sessions->count(),
                    'total_gaji' => $totalNominal,
                ]
            );

            foreach ($sessions as $sesi) {
                DetailGajiTutor::updateOrCreate(
                    [
                        'gaji_id' => $gaji->id,
                        'sesi_id' => $sesi->id,
                    ],
                    [
                        'nominal'    => $sesi->gaji,
                        'tipe'       => 'sesi',
                        'keterangan' => "Pendapatan sesi tanggal {$sesi->tanggal_sesi}",
                    ]
                );
            }

            DetailGajiTutor::updateOrCreate(
                [
                    'gaji_id'    => $gaji->id,
                    'tipe'       => 'tambahan',
                    'keterangan' => 'Bonus loyalitas bulan berjalan',
                ],
                [
                    'nominal' => 20000,
                    'sesi_id' => null,
                ]
            );

            $gaji->update(['total_gaji' => $gaji->detail()->sum('nominal')]);
        }
    }
}
