<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengembalian extends Model
{
    use HasFactory;
    
    protected $table = 'pengembalians';
    
    protected $fillable = [
        'peminjaman_id',
        'user_id',
        'tanggal_pengembalian',
        'catatan',
        'denda',
        'status',
    ];

    protected $casts = [
        'tanggal_pengembalian' => 'datetime',
    ];

    /**
     * Get the peminjaman for this pengembalian
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    /**
     * Get the user for this pengembalian
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
