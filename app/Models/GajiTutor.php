<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GajiTutor extends Model
{
    protected $table = 'gaji_tutor';

    protected $fillable = [
        'tutor_id',
        'total_sesi',
        'total_gaji',
        'bulan',
        'tahun'
    ];

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailGajiTutor::class, 'gaji_id');
    }
}
