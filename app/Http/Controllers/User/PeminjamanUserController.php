<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Tripod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanUserController extends Controller
{
    /**
     * Tampilkan daftar peminjaman user
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'dipinjam');
        
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.peminjaman.index', compact('peminjamans'));
    }

    /**
     * User mengembalikan tripod
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        // Cek apakah peminjaman milik user yang login
        if ($peminjaman->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak!');
        }

        // Cek apakah status sudah dikembalikan
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Tripod sudah dikembalikan sebelumnya!');
        }

        // Update status dan tanggal kembali
        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = now();
        $peminjaman->save();

        // Kembalikan stok tripod jika item_type adalah Tripod
        if ($peminjaman->item_type === Tripod::class) {
            $tripod = Tripod::find($peminjaman->item_id);
            if ($tripod) {
                $tripod->stok += $peminjaman->jumlah;
                $tripod->save();
            }
        }

        return back()->with('success', 'Tripod berhasil dikembalikan!');
    }
}
