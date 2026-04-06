<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    
    protected $fillable = [
        'user_id',
        'item_id',
        'item_type',
        'jumlah',
        'status',
        'status_detail',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_kembali_estimasi',
        'catatan',
        'denda'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_kembali_estimasi' => 'date',
        'denda' => 'decimal:2',
    ];

    // RELATIONSHIPS
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tripod()
    {
        return $this->belongsTo(Tripod::class, 'item_id');
    }

    public function videobooth()
    {
        return $this->belongsTo(VideoBooth::class, 'item_id');
    }

    // Get the item (tripod or videobooth) - for views
    public function getItemAttribute()
    {
        return $this->tripod ?? $this->videobooth;
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class, 'peminjaman_id')->orderBy('created_at', 'desc');
    }

    /**
     * Get the pengembalian for this peminjaman
     */
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    // COMPUTED ATTRIBUTES
    public function getStatusLabelAttribute()
    {
        $labels = [
            'baru' => 'Baru (Pending)',
            'dikonfirmasi' => 'Dikonfirmasi',
            'diambil' => 'Sudah Diambil',
            'dalam_pemeriksaan' => 'Dalam Pemeriksaan',
            'dikembalikan' => 'Dikembalikan',
            'hilang' => 'Hilang',
            'rusak' => 'Rusak',
        ];
        return $labels[$this->status_detail] ?? 'Unknown';
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'baru' => 'gray',
            'dikonfirmasi' => 'blue',
            'diambil' => 'yellow',
            'dalam_pemeriksaan' => 'orange',
            'dikembalikan' => 'green',
            'hilang' => 'red',
            'rusak' => 'red',
        ];
        return $colors[$this->status_detail] ?? 'gray';
    }

    // STATUS CHECKS
    public function isLate()
    {
        if ($this->status === 'dikembalikan' || $this->status === 'hilang') {
            return false;
        }
        
        if (!$this->tanggal_kembali_estimasi) {
            return false;
        }
        
        return Carbon::now()->isAfter($this->tanggal_kembali_estimasi);
    }

    public function getDaysLateAttribute()
    {
        if (!$this->isLate()) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->tanggal_kembali_estimasi);
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->status === 'dikembalikan' || !$this->tanggal_kembali_estimasi) {
            return null;
        }
        
        $remaining = $this->tanggal_kembali_estimasi->diffInDays(Carbon::now());
        return max(0, $remaining);
    }

    public function getBorrowDurationAttribute()
    {
        return $this->tanggal_pinjam->diffInDays($this->tanggal_kembali_estimasi ?? $this->tanggal_kembali ?? Carbon::now());
    }

    public function getStatusBadgeAttribute()
    {
        $badge = '';
        
        if ($this->isLate()) {
            $badge .= '🔴 '; // Red badge for late
        }
        
        if ($this->status === 'dikembalikan') {
            $badge .= '✅ Returned';
        } elseif ($this->status === 'hilang') {
            $badge .= '❌ Lost';
        } elseif ($this->status === 'rusak') {
            $badge .= '⚠️ Damaged';
        } else {
            $badge .= '📦 Active';
        }
        
        return $badge;
    }

    public function getEstimatedReturnFormattedAttribute()
    {
        if (!$this->tanggal_kembali_estimasi) {
            return 'Belum ditentukan';
        }
        
        return $this->tanggal_kembali_estimasi->format('d M Y');
    }

    // ACTIONS
    public function markAsConfirmed($notes = null)
    {
        $this->update([
            'status_detail' => 'dikonfirmasi',
            'catatan' => $notes ?? $this->catatan,
            'updated_at' => Carbon::now()
        ]);
    }

    public function markAsTaken()
    {
        $this->update(['status_detail' => 'diambil']);
    }

    public function markAsReturned($condition = 'baik')
    {
        $this->update([
            'status' => 'dikembalikan',
            'status_detail' => 'dikembalikan',
            'tanggal_kembali' => Carbon::now()
        ]);
    }

    public function markAsLost()
    {
        $this->update([
            'status' => 'hilang',
            'status_detail' => 'hilang'
        ]);
    }

    public function markAsDamaged($notes = null)
    {
        $this->update([
            'status' => 'rusak',
            'status_detail' => 'rusak',
            'catatan' => $notes ?? $this->catatan
        ]);
    }
}