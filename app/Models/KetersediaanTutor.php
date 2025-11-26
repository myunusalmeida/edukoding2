<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KetersediaanTutor extends Model
{
    protected $table = 'ketersediaan_tutor';

    protected $fillable = [
        'tutor_id',
        'hari',
        'jam_mulai',
        'jam_selesai'
    ];

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
