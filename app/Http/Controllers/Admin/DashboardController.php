<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Models\Peminjaman;
use App\Models\Tripod;
use App\Models\VideoBooth;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Penyewaan statistics
        $totalPenyewaan = Penyewaan::count();
        $pendingPenyewaan = Penyewaan::where('status', 'pending')->count();
        $activePenyewaan = Penyewaan::where('status', 'active')->count();
        $totalRevenueFromRentals = Penyewaan::sum('total_harga');
        $totalFinesFromRentals = Penyewaan::sum('denda');

        // 2. Peminjaman statistics (FIXED VARIABLE NAME)
        $totalPeminjaman = Peminjaman::count();
        $dpinjamPeminjaman = Peminjaman::where('status', 'dipinjam')->count(); 
        $dikembalikanPeminjaman = Peminjaman::where('status', 'dikembalikan')->count();

        // 3. Inventory
        $totalTripods = Tripod::sum('stok');
        $totalVideobooths = VideoBooth::sum('stok');

        // 4. Users
        $totalUsers = User::where('role', 'user')->count();

        // 5. Recent penyewaan
        $recentPenyewaan = Penyewaan::with(['user', 'tripod', 'videobooth'])
            ->latest('tanggal_sewa')
            ->limit(5)
            ->get();

        // 6. Penyewaan bulan ini
        $thisMonth = Carbon::now()->startOfMonth();
        $penyewaanThisMonth = Penyewaan::where('tanggal_sewa', '>=', $thisMonth)->count();
        $revenueThisMonth = Penyewaan::where('tanggal_sewa', '>=', $thisMonth)->sum('total_harga');

        // 7. Trend 7 hari terakhir
        $rentalTrend = Penyewaan::selectRaw('DATE(tanggal_sewa) as date, COUNT(*) as count')
            ->where('tanggal_sewa', '>=', Carbon::now()->subDays(7))
            ->groupByRaw('DATE(tanggal_sewa)')
            ->orderBy('date')
            ->get();

        // 8. Pie chart status
        $statusBreakdown = Penyewaan::groupBy('status')
            ->select('status', DB::raw('count(*) as count'))
            ->get();

        // 9. Top tripod
        $topTripods = Penyewaan::whereNotNull('tripod_id')
            ->groupBy('tripod_id')
            ->select('tripod_id', DB::raw('count(*) as rental_count'))
            ->with('tripod')
            ->orderByDesc('rental_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPenyewaan',
            'pendingPenyewaan',
            'activePenyewaan',
            'totalRevenueFromRentals',
            'totalFinesFromRentals',
            'totalPeminjaman',
            'dpinjamPeminjaman', // Sudah sesuai dengan Blade
            'dikembalikanPeminjaman',
            'totalTripods',
            'totalVideobooths',
            'totalUsers',
            'recentPenyewaan',
            'penyewaanThisMonth',
            'revenueThisMonth',
            'rentalTrend',
            'statusBreakdown',
            'topTripods'
        ));
    }
}  