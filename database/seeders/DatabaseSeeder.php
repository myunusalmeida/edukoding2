<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Edukoding',
            'username' => 'admin',
            'phone' => '08123456789',
            'alamat' => 'Jl. Contoh untuk admin',
            'role' => 'admin',
            'password' => Hash::make('password123')
        ]);

        $this->call([
            TarifTutorSeeder::class,
            KelasSeeder::class,
            SiswaSeeder::class,
            TutorSeeder::class,
            KetersediaanTutorSeeder::class,
            PendaftaranKelasSeeder::class,
            PenugasanMengajarSeeder::class,
            SesiMengajarSeeder::class,
            PeriodePertemuanSeeder::class,
            AbsensiSeeder::class,
            GajiTutorSeeder::class,
        ]);
    }
}
