<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailGajiTutor extends Model
{
    protected $table = 'detail_gaji_tutor';

    protected $fillable = [
        'gaji_id',
        'sesi_id',
        'nominal',
        'tipe',
        'keterangan'
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiMengajar::class, 'sesi_id');
    }

    public function gaji()
    {
        return $this->belongsTo(GajiTutor::class, 'gaji_id');
    }
}
