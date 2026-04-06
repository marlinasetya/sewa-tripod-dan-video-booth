<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use App\Models\VideoBooth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoBoothController extends Controller
{
    // LIST ALL VIDEOBOOTH RENTALS
    public function index()
    {
        $rentals = Penyewaan::whereNotNull('videobooth_id')
            ->with('videobooth', 'user')
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'pending' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'pending')->count(),
            'approved' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'approved')->count(),
            'active' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'active')->count(),
            'returned' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'returned')->count(),
            'cancelled' => Penyewaan::whereNotNull('videobooth_id')->where('status', 'cancelled')->count(),
        ];

        return view('petugas.videobooth.index', compact('rentals', 'stats'));
    }

    // DETAIL RENTAL
    public function detail(Penyewaan $penyewaan)
    {
        if ($penyewaan->videobooth_id === null) {
            abort(404);
        }

        return view('petugas.videobooth.detail', compact('penyewaan'));
    }

    // APPROVE RENTAL
    public function approve(Penyewaan $penyewaan)
    {
        if ($penyewaan->videobooth_id === null) {
            abort(404);
        }

        if ($penyewaan->status !== 'pending') {
            return back()->with('error', 'Status harus pending untuk approve');
        }

        // Check stok
        $rented = Penyewaan::whereNotNull('videobooth_id')
            ->where('videobooth_id', $penyewaan->videobooth_id)
            ->whereIn('status', ['approved', 'active'])
            ->sum('jumlah');

        if (($rented + $penyewaan->jumlah) > $penyewaan->videobooth->stok) {
            return back()->with('error', 'Stok VideoBooth tidak mencukupi');
        }

        $penyewaan->update(['status' => 'approved']);

        return back()->with('success', 'Sewa disetujui');
    }

    // MARK AS TAKEN/ACTIVE
    public function markAsTaken(Penyewaan $penyewaan)
    {
        if ($penyewaan->videobooth_id === null) {
            abort(404);
        }

        if ($penyewaan->status !== 'approved') {
            return back()->with('error', 'Status harus approved');
        }

        $penyewaan->update([
            'status' => 'active',
            'tanggal_sewa_aktual' => now(),
        ]);

        return back()->with('success', 'VideoBooth sudah diambil');
    }

    // MARK AS RETURNED
    public function markAsReturned(Request $request, Penyewaan $penyewaan)
    {
        if ($penyewaan->videobooth_id === null) {
            abort(404);
        }

        $validated = $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|numeric|min:0',
        ]);

        $status = $validated['kondisi'] === 'baik' ? 'returned' : 'returned_' . $validated['kondisi'];

        $penyewaan->update([
            'status' => $status,
            'tanggal_kembali_aktual' => now(),
            'kondisi_kembali' => $validated['kondisi'],
            'catatan_kembali' => $validated['catatan'],
            'denda' => $validated['denda'] ?? 0,
        ]);

        return back()->with('success', 'VideoBooth berhasil dikembalikan');
    }

    // REJECT RENTAL
    public function reject(Request $request, Penyewaan $penyewaan)
    {
        if ($penyewaan->videobooth_id === null) {
            abort(404);
        }

        $validated = $request->validate([
            'alasan' => 'required|string',
        ]);

        $penyewaan->update([
            'status' => 'rejected',
            'alasan_ditolak' => $validated['alasan'],
        ]);

        return back()->with('success', 'Sewa ditolak');
    }
}
