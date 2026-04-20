<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas'; // Nama tabel di database
    protected $fillable = ['nama', 'kategori', 'deskripsi', 'harga_weekday', 'harga_weekend'];

    // Relasi ke dokumentasi (Satu fasilitas punya banyak gambar)
    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class, 'fasilitas_id');
    }
}