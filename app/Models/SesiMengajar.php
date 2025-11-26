<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiMengajar extends Model
{
    protected $table = 'sesi_mengajar';

    protected $fillable = [
        'penugasan_id',
        'tanggal_sesi',
        'jam_mulai',
        'jam_selesai',
        'status'
    ];

    public function penugasan()
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_id');
    }

    public function absensi()
    {
        return $this->hasOne(Absensi::class, 'sesi_id');
    }

    public function getGajiAttribute()
    {
        $pendaftaran = $this->penugasan->pendaftaran;

        $tarif = TarifTutor::where('tipe', $pendaftaran->mode)->first();

        return $tarif ? $tarif->nominal : 0;
    }
}
