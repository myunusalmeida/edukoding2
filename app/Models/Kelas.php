<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'deskripsi',
        'jenjang', // usia cth: 10-16
        'harga_per_sesi',
        'tersedia_online', // boolean
        'tersedia_offline' // boolean
    ];

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranKelas::class, 'kelas_id');
    }
}
