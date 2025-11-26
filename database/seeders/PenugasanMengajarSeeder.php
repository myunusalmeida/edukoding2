<?php

namespace Database\Seeders;

use App\Models\PenugasanMengajar;
use App\Models\PendaftaranKelas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenugasanMengajarSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $pendaftaran = PendaftaranKelas::where('status', 'disetujui')->get();
        $tutors = User::where('role', 'tutor')->get();

        if ($pendaftaran->isEmpty() || $tutors->isEmpty()) {
            $this->command->warn('Tidak ada pendaftaran disetujui atau tutor untuk membuat penugasan.');
            return;
        }

        $tutorCount = $tutors->count();
        $tutorIndex = 0;

        foreach ($pendaftaran as $pendaftaranData) {
            $tutor = $tutors[$tutorIndex++ % $tutorCount];
            $mulai = Carbon::parse($pendaftaranData->jam_mulai_preferensi);
            $selesai = $mulai->copy()->addMinutes(60);

            PenugasanMengajar::updateOrCreate(
                ['pendaftaran_id' => $pendaftaranData->id],
                [
                    'tutor_id'     => $tutor->id,
                    'hari_mengajar' => $pendaftaranData->hari_preferensi,
                    'jam_mulai'     => $mulai->format('H:i:s'),
                    'jam_selesai'   => $selesai->format('H:i:s'),
                    'status'        => 'aktif',
                ]
            );
        }
    }
}
