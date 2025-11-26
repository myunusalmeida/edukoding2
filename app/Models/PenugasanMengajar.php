<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenugasanMengajar extends Model
{
    protected $table = 'penugasan_mengajar';

    protected $fillable = [
        'pendaftaran_id',
        'tutor_id',
        'hari_mengajar',
        'jam_mulai',
        'jam_selesai',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranKelas::class, 'pendaftaran_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function sesi()
    {
        return $this->hasMany(SesiMengajar::class, 'penugasan_id');
    }

    public function materi()
    {
        return $this->hasMany(PembelajaranPdf::class, 'penugasan_id');
    }
}
