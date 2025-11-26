<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Sertifikat extends Model
{
    protected $table = 'sertifikat';

    protected $fillable = [
        'pendaftaran_id',
        'tutor_id',
        'siswa_id',
        'file_path'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranKelas::class, 'pendaftaran_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function getUrlAttribute()
    {
        return Storage::url($this->file_path);
    }
}
