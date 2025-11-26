<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TutorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tutors = [
            [
                'name' => 'Dr. Ahmad Wijaya, M.Pd',
                'username' => 'ahmad_wijaya',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'tanggal_lahir' => '1985-03-15',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Siti Nurhaliza, S.Pd',
                'username' => 'siti_nurhaliza',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567891',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'tanggal_lahir' => '1990-07-22',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso, M.Sc',
                'username' => 'budi_santoso',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567892',
                'alamat' => 'Jl. Gatot Subroto No. 78, Surabaya',
                'tanggal_lahir' => '1988-11-30',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dewi Lestari, S.Si',
                'username' => 'dewi_lestari',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567893',
                'alamat' => 'Jl. Thamrin No. 56, Medan',
                'tanggal_lahir' => '1992-05-18',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rizki Pratama, S.Pd',
                'username' => 'rizki_pratama',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567894',
                'alamat' => 'Jl. Diponegoro No. 34, Yogyakarta',
                'tanggal_lahir' => '1991-09-12',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maya Sari, M.T',
                'username' => 'maya_sari',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567895',
                'alamat' => 'Jl. Ahmad Yani No. 67, Semarang',
                'tanggal_lahir' => '1987-12-05',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fajar Nugroho, S.Pd',
                'username' => 'fajar_nugroho',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567896',
                'alamat' => 'Jl. Pahlawan No. 89, Malang',
                'tanggal_lahir' => '1993-02-28',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Linda Wati, S.S',
                'username' => 'linda_wati',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567897',
                'alamat' => 'Jl. Hayam Wuruk No. 23, Denpasar',
                'tanggal_lahir' => '1990-08-14',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hendra Kurniawan, M.Pd',
                'username' => 'hendra_kurniawan',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567898',
                'alamat' => 'Jl. Sisingamangaraja No. 12, Makassar',
                'tanggal_lahir' => '1986-04-20',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Anita Permata, S.Pd',
                'username' => 'anita_permata',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'tutor',
                'phone' => '081234567899',
                'alamat' => 'Jl. Juanda No. 45, Palembang',
                'tanggal_lahir' => '1994-01-08',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('users')->insert($tutors);
    }
}
