<?php

namespace Database\Seeders;

use App\Models\PeriodePertemuan;
use App\Models\PendaftaranKelas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeriodePertemuanSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $pendaftarans = PendaftaranKelas::with(['penugasan.sesi'])->where('status', 'disetujui')->get();

        if ($pendaftarans->isEmpty()) {
            $this->command->warn('Tidak ada pendaftaran disetujui untuk membuat periode pertemuan.');
            return;
        }

        foreach ($pendaftarans as $pendaftaran) {
            if (! $pendaftaran->penugasan) {
                continue;
            }

            $sesiSorted = $pendaftaran->penugasan->sesi->sortBy('tanggal_sesi');

            foreach ($sesiSorted->values() as $index => $sesi) {
                $status = match ($sesi->status) {
                    'selesai' => 'selesai',
                    'dibatalkan' => 'batal',
                    default => 'belum',
                };

                PeriodePertemuan::updateOrCreate(
                    [
                        'pendaftaran_id' => $pendaftaran->id,
                        'pertemuan_ke'   => $index + 1,
                    ],
                    [
                        'tanggal' => $sesi->tanggal_sesi,
                        'status'  => $status,
                    ]
                );
            }
        }
    }
}
