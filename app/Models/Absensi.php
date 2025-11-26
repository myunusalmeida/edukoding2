<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'sesi_id',
        'tutor_id',
        'siswa_id',
        'status',
        'bukti_foto',
        'catatan'
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiMengajar::class, 'sesi_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}
