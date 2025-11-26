<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KetersediaanTutor;
use App\Models\User;

class KetersediaanTutorSeeder extends Seeder
{
    public function run(): void
    {
        $tutors = User::where('role', 'tutor')->get();

        // Hari dalam angka
        $hariList = [1, 2, 3, 4, 5, 6]; // Senin–Sabtu

        foreach ($tutors as $tutor) {

            // Setiap tutor diberi 3 hari acak
            $randomDays = array_rand($hariList, 3);

            foreach ($randomDays as $i) {

                KetersediaanTutor::create([
                    'tutor_id'   => $tutor->id,
                    'hari'       => $hariList[$i], // angka 1–6
                    'jam_mulai'  => '13:00',
                    'jam_selesai' => '14:00',
                ]);
            }
        }
    }
}
