<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodePertemuan extends Model
{
    protected $table = 'periode_pertemuan';

    protected $fillable = [
        'pendaftaran_id',
        'pertemuan_ke',
        'tanggal',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranKelas::class, 'pendaftaran_id');
    }
}
