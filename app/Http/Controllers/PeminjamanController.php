<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\VideoBooth;
use App\Models\Tripod;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $peminjamans = Peminjaman::with(['user', 'tripod', 'videobooth'])
            ->when($search, function($query, $search){
                $query->where(function($q) use ($search) {
                    $q->whereHas('tripod', function($subQ) use ($search){
                        $subQ->where('nama_tripod', 'like', "%{$search}%")
                             ->orWhere('merk', 'like', "%{$search}%");
                    })
                    ->orWhereHas('videobooth', function($subQ) use ($search){
                        $subQ->where('nama_videobooth', 'like', "%{$search}%")
                             ->orWhere('merk', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(10);

        return view('admin.Peminjaman.index', compact('peminjamans', 'search'));
    }

    public function create()
    {
        $videobooths = VideoBooth::all();
        $tripods = Tripod::all();
        return view('admin.Peminjaman.create', compact('videobooths', 'tripods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required',
            'item_type' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        $itemModel = $request->item_type;
        $item = $itemModel::findOrFail($request->item_id);

        if($item->stok < $request->jumlah){
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'item_type' => $itemModel,
            'jumlah' => $request->jumlah,
            'status' => 'dipinjam',
            'tanggal_pinjam' => now(),
        ]);

        $item->stok -= $request->jumlah;
        $item->save();

        return redirect()->route('admin.peminjaman.index')->with('success', 'Penyewaan berhasil ditambahkan!');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::with('item')->findOrFail($id);
        $item = $peminjaman->item;

        $item->stok += $peminjaman->jumlah;
        $item->save();

        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = now();
        $peminjaman->save();

        return back()->with('success', 'Barang berhasil dikembalikan!');
    }

    /**
     * Approve a peminjaman request
     */
    public function approve(Request $request, Peminjaman $peminjaman)
    {
        $peminjaman->update([
            'approval_status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'approve',
            'description' => 'Peminjaman #' . $peminjaman->id . ' disetujui',
        ]);

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    /**
     * Reject a peminjaman request
     */
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:5',
        ]);

        $peminjaman->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'reject',
            'description' => 'Peminjaman #' . $peminjaman->id . ' ditolak',
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak');
    }

    /**
     *Laporan peminjaman
     */
    public function laporan()
    {
        $peminjamans = Peminjaman::with(['user', 'tripod', 'videobooth'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('admin.peminjaman.laporan', compact('peminjamans'));
    }
}