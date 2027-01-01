<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStok extends Model
{
    protected $fillable = [
        'laptop_id',
        'user_id',
        'jenis',
        'jumlah',
        'keterangan',
    ];

    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}