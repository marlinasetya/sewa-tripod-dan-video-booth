<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoBooth extends Model
{
    protected $fillable = [
        'nama',
        'merk',
        'harga',
        'stok',
        'gambar',
        'deskripsi'
    ];

    // RELATIONSHIPS
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'item_id')
            ->where('item_type', self::class);
    }

    // Stock management
    public function getAvailableStockAttribute()
    {
        $rented = $this->peminjamans()
            ->whereIn('status_detail', ['baru', 'dikonfirmasi', 'diambil', 'dalam_pemeriksaan'])
            ->sum('jumlah');
        
        return $this->stok - $rented;
    }
}