<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifTutor extends Model
{
    protected $table = 'tarif_tutor';

    protected $fillable = [
        'tipe',
        'nominal'
    ];
}
