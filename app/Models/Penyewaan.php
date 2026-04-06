<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Penyewaan extends Model
{
    protected $table = 'penyewaans';

    protected $fillable = [
        'user_id',
        'tripod_id',
        'videobooth_id',
        'nama_penyewa',
        'no_hp',
        'tanggal_sewa',
        'tanggal_kembali',
        'tanggal_sewa_aktual',
        'tanggal_kembali_aktual',
        'durasi_hari',
        'jumlah',
        'total_harga',
        'status',
        'notes',
        'kondisi_kembali',
        'catatan_kembali',
        'denda',
        'alasan_ditolak',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_sewa_aktual' => 'datetime',
        'tanggal_kembali_aktual' => 'datetime',
        'total_harga' => 'decimal:2',
        'denda' => 'decimal:2',
    ];

    // RELATIONSHIPS
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tripod()
    {
        return $this->belongsTo(Tripod::class);
    }

    public function videobooth()
    {
        return $this->belongsTo(VideoBooth::class);
    }

    // STATUS CHECKS
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isActive()
    {
        return $this->status === 'active' || $this->status === 'ongoing';
    }

    public function isReturned()
    {
        return str_contains($this->status, 'returned');
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled' || $this->status === 'rejected';
    }

    // COMPUTED ATTRIBUTES
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Approval',
            'approved' => 'Disetujui',
            'active' => 'Sedang Disewa',
            'returned' => 'Dikembalikan (Baik)',
            'returned_rusak' => 'Dikembalikan (Rusak)',
            'returned_hilang' => 'Dikembalikan (Hilang)',
            'cancelled' => 'Dibatalkan',
            'rejected' => 'Ditolak',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'yellow',
            'approved' => 'blue',
            'active' => 'green',
            'returned' => 'green',
            'returned_rusak' => 'orange',
            'returned_hilang' => 'red',
            'cancelled' => 'gray',
            'rejected' => 'red',
        ];
        return $colors[$this->status] ?? 'gray';
    }

    public function getItemNameAttribute()
    {
        if ($this->tripod) {
            return $this->tripod->nama_tripod ?? 'Tripod';
        }
        if ($this->videobooth) {
            return $this->videobooth->nama;
        }
        return 'Item';
    }

    public function getTotalAmountAttribute()
    {
        return $this->total_harga + ($this->denda ?? 0);
    }

    // DAYS REMAINING
    public function getDaysRemainingAttribute()
    {
        if ($this->isReturned() || $this->isCancelled()) {
            return 0;
        }
        return Carbon::parse($this->tanggal_kembali)->diffInDays(now());
    }

    // IS OVERDUE
    public function isOverdue()
    {
        if ($this->isReturned() || $this->isCancelled()) {
            return false;
        }
        return Carbon::now()->isAfter($this->tanggal_kembali);
    }
}
