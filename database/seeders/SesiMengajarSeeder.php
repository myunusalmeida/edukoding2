<?php

namespace Database\Seeders;

use App\Models\PenugasanMengajar;
use App\Models\SesiMengajar;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SesiMengajarSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $penugasans = PenugasanMengajar::with('pendaftaran')->get();

        if ($penugasans->isEmpty()) {
            $this->command->warn('Tidak ada penugasan untuk membuat sesi mengajar.');
            return;
        }

        $dateOffsets = [-10, -4, 3];
        $statusCycle = ['selesai', 'selesai', 'akan_datang'];

        foreach ($penugasans as $penugasan) {
            foreach ($dateOffsets as $index => $offset) {
                $tanggal = Carbon::now()->addDays($offset)->format('Y-m-d');
                SesiMengajar::updateOrCreate(
                    [
                        'penugasan_id' => $penugasan->id,
                        'tanggal_sesi' => $tanggal,
                    ],
                    [
                        'jam_mulai'  => $penugasan->jam_mulai ?? '13:00:00',
                        'jam_selesai' => $penugasan->jam_selesai ?? '14:00:00',
                        'status'     => $statusCycle[$index % count($statusCycle)],
                    ]
                );
            }
        }
    }
}
