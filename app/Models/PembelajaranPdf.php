<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelajaranPdf extends Model
{
    protected $table = 'pembelajaran_pdfs';

    protected $fillable = [
        'penugasan_id',
        'title',
        'file_name',
        'file_path',
    ];

    public function penugasan()
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_id');
    }
}
