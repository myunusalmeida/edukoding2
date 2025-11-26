<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Raport extends Model
{
    protected $table = 'raport';

    protected $fillable = [
        'pendaftaran_id',
        'nilai',
        'catatan_tutor'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranKelas::class);
    }
}
