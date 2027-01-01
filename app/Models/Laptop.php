<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    protected $fillable = [
        'merek_id',
        'kategori_id',
        'nama_laptop',
        'prosesor',
        'ram',
        'storage',
        'gpu',
        'baterai',
        'harga_beli',
        'harga_jual',
        'stok',
        'gambar',
        'deskripsi',
    ];

    public function merek()
    {
        return $this->belongsTo(Merek::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function riwayatStoks()
    {
        return $this->hasMany(RiwayatStok::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}