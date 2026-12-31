<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'keterangan',
        'tanggal',
        'nominal',
    ];

    // Relasi Inverse One to Many: Satu Transaksi milik satu Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}