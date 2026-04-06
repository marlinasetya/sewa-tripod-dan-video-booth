<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'kode_kategori',
    ];

    /**
     * Get the tripods for this kategori
     */
    public function tripods()
    {
        return $this->hasMany(Tripod::class);
    }
}
