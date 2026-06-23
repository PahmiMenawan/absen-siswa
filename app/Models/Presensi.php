<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'tanggal',
    'jam_masuk',
    'jam_pulang',
    'foto_masuk',
    'foto_pulang',
    'lat',
    'lng'
])]

class Presensi extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
