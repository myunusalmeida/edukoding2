<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\SesiMengajar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $sesiSelesai = SesiMengajar::with(['penugasan.pendaftaran'])->where('status', 'selesai')->get();

        if ($sesiSelesai->isEmpty()) {
            $this->command->warn('Tidak ada sesi selesai untuk membuat absensi.');
            return;
        }

        foreach ($sesiSelesai as $sesi) {
            Absensi::updateOrCreate(
                ['sesi_id' => $sesi->id],
                [
                    'tutor_id'    => $sesi->penugasan->tutor_id,
                    'siswa_id'    => $sesi->penugasan->pendaftaran->siswa_id,
                    'status'      => 'hadir',
                    'bukti_foto'  => "absensi/{$sesi->id}.jpg",
                    'catatan'     => 'Sesi berjalan dengan lancar.',
                ]
            );
        }
    }
}
