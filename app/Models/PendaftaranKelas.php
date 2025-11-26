<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranKelas extends Model
{
    protected $table = 'pendaftaran_kelas';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'hari_preferensi',
        'jam_mulai_preferensi',
        'mode',
        'status',
        'total_biaya',
        'bukti_pembayaran',
        'catatan'
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function penugasan()
    {
        return $this->hasOne(PenugasanMengajar::class, 'pendaftaran_id');
    }

    public function periode()
    {
        return $this->hasMany(PeriodePertemuan::class, 'pendaftaran_id');
    }

    public function sertifikat()
    {
        return $this->hasOne(Sertifikat::class, 'pendaftaran_id');
    }

    public function tarifTutor()
    {
        return TarifTutor::where('tipe', $this->mode)->first();
    }
}
