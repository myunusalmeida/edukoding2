<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelas = [
            [
                'nama_kelas' => 'Web Development Fullstack',
                'deskripsi' => 'Belajar membuat website modern dari frontend hingga backend. Menggunakan HTML, CSS, JavaScript, dan PHP Laravel.',
                'jenjang' => '15-25',
                'harga_per_sesi' => 120000,
                'tersedia_online' => true,
                'tersedia_offline' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'Data Science dengan Python',
                'deskripsi' => 'Kelas analisis data dan machine learning menggunakan Python, Pandas, NumPy, dan Scikit-learn. Cocok untuk pemula data science.',
                'jenjang' => '17-30',
                'harga_per_sesi' => 150000,
                'tersedia_online' => true,
                'tersedia_offline' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'Mobile App Development Flutter',
                'deskripsi' => 'Buat aplikasi mobile cross-platform untuk iOS dan Android menggunakan Flutter dan Dart. Satu codebase untuk dua platform.',
                'jenjang' => '16-28',
                'harga_per_sesi' => 130000,
                'tersedia_online' => true,
                'tersedia_offline' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'UI/UX Design Fundamentals',
                'deskripsi' => 'Belajar prinsip desain antarmuka dan pengalaman pengguna. Menggunakan Figma untuk membuat prototype yang interaktif.',
                'jenjang' => '15-26',
                'harga_per_sesi' => 95000,
                'tersedia_online' => true,
                'tersedia_offline' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'Cyber Security untuk Pemula',
                'deskripsi' => 'Pengenalan keamanan siber, ethical hacking, dan cara melindungi sistem dari serangan. Tools dan teknik dasar security.',
                'jenjang' => '18-35',
                'harga_per_sesi' => 110000,
                'tersedia_online' => false,
                'tersedia_offline' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'Game Development dengan Unity',
                'deskripsi' => 'Buat game 2D dan 3D menggunakan Unity Engine dan C#. Dari konsep dasar hingga publish game sederhana.',
                'jenjang' => '14-24',
                'harga_per_sesi' => 140000,
                'tersedia_online' => true,
                'tersedia_offline' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        Kelas::insert($kelas);
    }
}
