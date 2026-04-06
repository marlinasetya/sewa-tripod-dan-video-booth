<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tripod extends Model
{
    protected $fillable = [
        'nama_tripod',
        'merk',
        'harga',
        'harga_sewa',
        'stok',
        'deskripsi',
        'gambar',
        'status',
        'kategori_id',
    ];

    /**
     * Get the kategori for this tripod
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Relationship dengan Peminjaman
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
