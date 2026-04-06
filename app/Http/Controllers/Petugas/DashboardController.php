<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Tripod;
use App\Models\VideoBooth;
use App\Models\Penyewaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the petugas dashboard with comprehensive stats
     */
    public function index()
    {
        // Basic Statistics
        $totalPinjam = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')
            ->orWhere('status_detail', 'diambil')
            ->count();
        $sudahDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();
        $totalUser = User::where('role', 'user')->count();

        // Late/Overdue Detection
        $peminjamanTerlambat = Peminjaman::where('status', 'dipinjam')
            ->where(function($q) {
                $q->where('tanggal_kembali_estimasi', '<', Carbon::now())
                  ->orWhereRaw("DATE_ADD(tanggal_pinjam, INTERVAL 7 DAY) < NOW()");
            })
            ->with('user', 'tripod')
            ->get();

        $terlambatCount = $peminjamanTerlambat->count();

        // Items at Risk
        $itemRusak = Peminjaman::where('status_detail', 'rusak')->count();
        $itemHilang = Peminjaman::where('status_detail', 'hilang')->count();

        // Recent Transactions (with more detail)
        $recentBorrowings = Peminjaman::with(['user', 'tripod', 'activities'])
            ->latest()
            ->take(10)
            ->get();

        // Borrowings in Need of Action
        $needsAction = Peminjaman::with('user')
            ->where(function($q) {
                $q->where('status_detail', 'baru')
                  ->orWhere('status_detail', 'dikonfirmasi')
                  ->orWhere('status_detail', 'dalam_pemeriksaan');
            })
            ->get();

        // Duration Summary
        $avgBorrowDuration = Peminjaman::where('status', 'dipinjam')
            ->selectRaw('AVG(DATEDIFF(tanggal_kembali_estimasi, tanggal_pinjam)) as avg_duration')
            ->first()
            ->avg_duration ?? 0;

        // Popular Items
        $popularItems = Peminjaman::select('item_id')
            ->where('item_type', \App\Models\Tripod::class)
            ->groupBy('item_id')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(5)
            ->with('tripod')
            ->get();

        // Status Breakdown
        $statusBreakdown = [
            'baru' => Peminjaman::where('status_detail', 'baru')->count(),
            'dikonfirmasi' => Peminjaman::where('status_detail', 'dikonfirmasi')->count(),
            'diambil' => Peminjaman::where('status_detail', 'diambil')->count(),
            'dalam_pemeriksaan' => Peminjaman::where('status_detail', 'dalam_pemeriksaan')->count(),
            'dikembalikan' => Peminjaman::where('status', 'dikembalikan')->count(),
            'hilang' => Peminjaman::where('status_detail', 'hilang')->count(),
            'rusak' => Peminjaman::where('status_detail', 'rusak')->count(),
        ];

        // Total Denda
        $totalDenda = Peminjaman::sum('denda');

        // VideoBooth Stats
        $totalSewa = Penyewaan::whereNotNull('videobooth_id')->count();
        $sewaActive = Penyewaan::whereNotNull('videobooth_id')->whereIn('status', ['approved', 'active'])->count();
        $sewaReturned = Penyewaan::whereNotNull('videobooth_id')->where('status', 'returned')->count();
        $videoBooth = VideoBooth::all();
        $videoboothStats = [
            'total' => $videoBooth->count(),
            'in_stock' => $videoBooth->sum('stok'),
            'rented' => Penyewaan::whereNotNull('videobooth_id')->whereIn('status', ['approved', 'active'])->sum('jumlah'),
        ];
        $videoboothStatusBreakdown = [
            'pending' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'pending')->count(),
            'approved' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'approved')->count(),
            'active' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'active')->count(),
            'returned' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'returned')->count(),
            'cancelled' => Penyewaan::whereNotNull('videobooth_id')->whereIn('status', ['cancelled', 'rejected'])->count(),
        ];

        return view('petugas.dashboard-enhanced', compact(
            'totalPinjam',
            'sedangDipinjam',
            'sudahDikembalikan',
            'totalUser',
            'peminjamanTerlambat',
            'terlambatCount',
            'itemRusak',
            'itemHilang',
            'recentBorrowings',
            'needsAction',
            'avgBorrowDuration',
            'popularItems',
            'statusBreakdown',
            'totalDenda',
            'totalSewa',
            'sewaActive',
            'sewaReturned',
            'videoboothStats',
            'videoboothStatusBreakdown'
        ));
    }

    /**
     * Get detailed info for a specific borrowing
     */
    public function getDetailBorrowing(Peminjaman $peminjaman)
    {
        return response()->json([
            'id' => $peminjaman->id,
            'user' => $peminjaman->user,
            'item' => $peminjaman->tripod,
            'status' => $peminjaman->status_detail,
            'statusLabel' => $peminjaman->status_label,
            'isLate' => $peminjaman->isLate(),
            'daysLate' => $peminjaman->days_late,
            'daysRemaining' => $peminjaman->days_remaining,
            'tanggalPinjam' => $peminjaman->tanggal_pinjam->format('d M Y'),
            'tanggalKembaliEstimasi' => $peminjaman->estimated_return_formatted,
            'catatan' => $peminjaman->catatan,
            'activities' => $peminjaman->activities,
            'denda' => $peminjaman->denda,
        ]);
    }
}
