<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $fillable = [
        'laptop_id',
        'kriteria_id',
        'nilai',
    ];

    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}