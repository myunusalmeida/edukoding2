<?php

namespace Database\Seeders;

use App\Models\TarifTutor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifTutorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TarifTutor::updateOrCreate(
            ['tipe' => 'offline'],
            ['nominal' => 50000]
        );

        TarifTutor::updateOrCreate(
            ['tipe' => 'online'],
            ['nominal' => 30000]
        );

        TarifTutor::updateOrCreate(
            ['tipe' => 'tambahan'],
            ['nominal' => 75000]
        );
    }
}
