<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PendaftaranKelas;
use App\Models\User;
use App\Models\Kelas;

class PendaftaranKelasSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = User::where('role', 'siswa')->get();
        $kelas = Kelas::all();

        if ($siswa->count() < 4 || $kelas->isEmpty()) {
            $this->command->warn("Minimal harus ada 4 siswa dan setidaknya 1 kelas untuk seed pendaftaran.");
            return;
        }

        $registrations = [
            ['siswa' => 0, 'kelas' => 0, 'hari' => 1, 'jam' => '10:00', 'mode' => 'offline', 'status' => 'pending',    'total' => 500000, 'bukti' => null,                   'catatan' => null],
            ['siswa' => 1, 'kelas' => 0, 'hari' => 2, 'jam' => '09:00', 'mode' => 'online',  'status' => 'disetujui', 'total' => 650000, 'bukti' => 'bukti1.jpg',            'catatan' => null],
            ['siswa' => 2, 'kelas' => 1, 'hari' => 3, 'jam' => '14:00', 'mode' => 'offline', 'status' => 'disetujui', 'total' => 700000, 'bukti' => 'bukti2.jpg',            'catatan' => null],
            ['siswa' => 3, 'kelas' => 2, 'hari' => 4, 'jam' => '16:00', 'mode' => 'online',  'status' => 'disetujui', 'total' => 550000, 'bukti' => 'bukti3.jpg',            'catatan' => null],
            ['siswa' => 4, 'kelas' => 3, 'hari' => 5, 'jam' => '08:30', 'mode' => 'offline', 'status' => 'disetujui', 'total' => 480000, 'bukti' => 'bukti4.jpg',            'catatan' => null],
            ['siswa' => 5, 'kelas' => 4, 'hari' => 1, 'jam' => '10:30', 'mode' => 'offline', 'status' => 'disetujui', 'total' => 520000, 'bukti' => 'bukti5.jpg',            'catatan' => null],
            ['siswa' => 6, 'kelas' => 2, 'hari' => 2, 'jam' => '13:00', 'mode' => 'online',  'status' => 'disetujui', 'total' => 600000, 'bukti' => 'bukti6.jpg',            'catatan' => null],
            ['siswa' => 7, 'kelas' => 1, 'hari' => 3, 'jam' => '15:00', 'mode' => 'offline', 'status' => 'disetujui', 'total' => 630000, 'bukti' => 'bukti7.jpg',            'catatan' => null],
            ['siswa' => 8, 'kelas' => 4, 'hari' => 4, 'jam' => '12:00', 'mode' => 'online',  'status' => 'ditolak',   'total' => 400000, 'bukti' => 'bukti_tidak_valid.jpg','catatan' => 'Bukti kabur'],
            ['siswa' => 9, 'kelas' => 5, 'hari' => 5, 'jam' => '11:00', 'mode' => 'online',  'status' => 'disetujui', 'total' => 710000, 'bukti' => 'bukti8.jpg',            'catatan' => null],
            ['siswa' => 10,'kelas' => 3, 'hari' => 6, 'jam' => '09:30', 'mode' => 'offline', 'status' => 'disetujui', 'total' => 495000, 'bukti' => 'bukti9.jpg',            'catatan' => null],
            ['siswa' => 11,'kelas' => 0, 'hari' => 1, 'jam' => '14:00', 'mode' => 'online',  'status' => 'ditolak',   'total' => 450000, 'bukti' => null,                   'catatan' => 'Applying terlalu terlambat'],
        ];

        foreach ($registrations as $item) {
            if (!isset($siswa[$item['siswa']]) || !isset($kelas[$item['kelas']])) {
                continue;
            }

            PendaftaranKelas::updateOrCreate(
                [
                    'siswa_id' => $siswa[$item['siswa']]->id,
                    'kelas_id' => $kelas[$item['kelas']]->id,
                ],
                [
                    'hari_preferensi'      => $item['hari'],
                    'jam_mulai_preferensi' => $item['jam'],
                    'mode'                 => $item['mode'],
                    'status'               => $item['status'],
                    'total_biaya'          => $item['total'],
                    'bukti_pembayaran'     => $item['bukti'],
                    'catatan'              => $item['catatan'],
                ]
            );
        }
    }
}
