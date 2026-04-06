<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'peminjaman_id',
        'user_id',
        'action',
        'description',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'json',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Get icon based on action
    public function getIconAttribute()
    {
        $icons = [
            'created' => '✨',
            'confirmed' => '✅',
            'taken' => '📦',
            'returned' => '🔄',
            'lost' => '❌',
            'damaged' => '⚠️',
            'updated' => '✏️',
            'note_added' => '📝',
        ];
        return $icons[$this->action] ?? '📌';
    }

    public function getActionLabelAttribute()
    {
        $labels = [
            'created' => 'Dibuat',
            'confirmed' => 'Dikonfirmasi',
            'taken' => 'Diambil',
            'returned' => 'Dikembalikan',
            'lost' => 'Hilang',
            'damaged' => 'Rusak',
            'updated' => 'Diubah',
            'note_added' => 'Catatan Ditambah',
        ];
        return $labels[$this->action] ?? 'Aktivitas';
    }
}
