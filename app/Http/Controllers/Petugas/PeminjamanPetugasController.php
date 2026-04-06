<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Tripod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanPetugasController extends Controller
{
    /**
     * Tampilkan daftar penyewaan untuk petugas
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $peminjamans = Peminjaman::query()
            ->when($search, function($query) use ($search) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('petugas.peminjaman.index', compact('peminjamans', 'search', 'status'));
    }

    /**
     * Form tambah penyewaan
     */
    public function create()
    {
        $users = User::where('role', 'user')->get();
        $tripods = Tripod::where('stok', '>', 0)->get();
        return view('petugas.peminjaman.create', compact('users', 'tripods'));
    }

    /**
     * Simpan penyewaan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:tripods,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $tripod = Tripod::findOrFail($request->item_id);
        
        if ($tripod->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        Peminjaman::create([
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,
            'item_type' => Tripod::class,
            'jumlah' => $request->jumlah,
            'status' => 'dipinjam',
            'tanggal_pinjam' => $request->tanggal_pinjam,
        ]);

        $tripod->stok -= $request->jumlah;
        $tripod->save();

        return redirect()->route('petugas.peminjaman.index')->with('success', 'Penyewaan berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail penyewaan
     */
    public function show(Peminjaman $peminjaman)
    {
        return view('petugas.peminjaman.show', compact('peminjaman'));
    }

    /**
     * Form edit penyewaan
     */
    public function edit(Peminjaman $peminjaman)
    {
        $users = User::where('role', 'user')->get();
        $tripods = Tripod::all();
        return view('petugas.peminjaman.edit', compact('peminjaman', 'users', 'tripods'));
    }

    /**
     * Update penyewaan
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:tripods,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        // Update data jika bukan penyewaan yang sudah dikembalikan
        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->user_id = $request->user_id;
            $peminjaman->item_id = $request->item_id;
            $peminjaman->item_type = Tripod::class;
            $peminjaman->jumlah = $request->jumlah;
            $peminjaman->tanggal_pinjam = $request->tanggal_pinjam;
            $peminjaman->save();
        }

        return redirect()->route('petugas.peminjaman.show', $peminjaman->id)->with('success', 'Penyewaan berhasil diperbarui!');
    }

    /**
     * Hapus penyewaan
     */
    public function destroy(Peminjaman $peminjaman)
    {
        // Jika masih dipinjam, kembalikan stok
        if ($peminjaman->status === 'dipinjam') {
            $tripod = Tripod::find($peminjaman->item_id);
            if ($tripod) {
                $tripod->stok += $peminjaman->jumlah;
                $tripod->save();
            }
        }

        $peminjaman->delete();

        return redirect()->route('petugas.peminjaman.index')->with('success', 'Penyewaan berhasil dihapus!');
    }

    /**
     * Konfirmasi pengembalian barang
     */
    public function konfirmasiKembali(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Hanya item yang sedang dipinjam yang bisa dikonfirmasi pengembaliannya!');
        }

        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = now();
        $peminjaman->save();

        // Kembalikan stok
        if ($peminjaman->item_type === Tripod::class) {
            $tripod = Tripod::find($peminjaman->item_id);
            if ($tripod) {
                $tripod->stok += $peminjaman->jumlah;
                $tripod->save();
            }
        }

        return back()->with('success', 'Pengembalian berhasil dikonfirmasi!');
    }

    /**
     * Verifikasi penyewaan baru
     */
    public function verifikasiPinjam(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Item sudah diverifikasi sebelumnya!');
        }

        // Update verifikasi/tanggal diverifikasi
        $peminjaman->update(['verified_at' => now()]);

        return back()->with('success', 'Penyewaan berhasil diverifikasi!');
    }

    /**
     * Laporan penyewaan
     */
    public function laporan(Request $request)
    {
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        $peminjamans = Peminjaman::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->with('user')
            ->get();

        $statistik = [
            'total' => $peminjamans->count(),
            'dipinjam' => $peminjamans->where('status', 'dipinjam')->count(),
            'dikembalikan' => $peminjamans->where('status', 'dikembalikan')->count(),
        ];

        return view('petugas.peminjaman.laporan', compact('peminjamans', 'statistik', 'bulan', 'tahun'));
    }

    /**
     * Profil petugas
     */
    public function profile(Request $request)
    {
        $user = Auth::user();
        return view('petugas.profil', compact('user'));
    }

    /**
     * Quick Action: Confirm borrowing
     */
    public function confirmBorrowing(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali_estimasi' => 'required|date|after:today',
            'catatan' => 'nullable|string|max:500'
        ]);

        $peminjaman->update([
            'status_detail' => 'dikonfirmasi',
            'tanggal_kembali_estimasi' => $request->tanggal_kembali_estimasi,
            'catatan' => $request->catatan
        ]);

        \App\Models\ActivityLog::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'action' => 'confirmed',
            'description' => 'Peminjaman Dikonfirmasi'
        ]);

        return back()->with('success', 'Peminjaman berhasil dikonfirmasi!');
    }

    /**
     * Quick Action: Mark as taken
     */
    public function markAsTaken(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status_detail !== 'dikonfirmasi') {
            return back()->with('error', 'Hanya peminjaman yang dikonfirmasi yang bisa diambil!');
        }

        $peminjaman->update(['status_detail' => 'diambil']);

        \App\Models\ActivityLog::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'action' => 'taken',
            'description' => 'Item Sudah Diambil oleh Peminjam'
        ]);

        return back()->with('success', 'Item berhasil dimarkah sebagai diambil!');
    }

    /**
     * Quick Action: Return borrowing
     */
    public function returnBorrowing(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
            'catatan_pengembalian' => 'nullable|string|max:500',
            'denda' => 'nullable|numeric|min:0'
        ]);

        if ($request->kondisi === 'hilang') {
            $peminjaman->markAsLost();
            $message = 'Item Hilang - Laporan sudah dicatat';
        } elseif ($request->kondisi === 'rusak') {
            $peminjaman->markAsDamaged($request->catatan_pengembalian);
            $message = 'Item Rusak - Dicatat untuk pengecekan lebih lanjut';
        } else {
            $peminjaman->markAsReturned();
            $message = 'Pengembalian berhasil dikonfirmasi!';
        }

        // Update denda jika ada
        if ($request->denda) {
            $peminjaman->update(['denda' => $request->denda]);
        }

        \App\Models\ActivityLog::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'action' => 'returned',
            'description' => 'Item Dikembalikan - Kondisi: ' . ucfirst($request->kondisi),
            'metadata' => ['kondisi' => $request->kondisi]
        ]);

        // Return stock if baik/good condition
        if ($request->kondisi === 'baik') {
            $tripod = Tripod::find($peminjaman->item_id);
            if ($tripod) {
                $tripod->stok += $peminjaman->jumlah;
                $tripod->save();
            }
        }

        return back()->with('success', $message);
    }

    /**
     * Quick Action: Mark as damaged
     */
    public function markAsDamaged(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'catatan' => 'required|string|max:500',
            'denda' => 'nullable|numeric|min:0'
        ]);

        $peminjaman->markAsDamaged($request->catatan);
        
        if ($request->denda) {
            $peminjaman->update(['denda' => $request->denda]);
        }

        \App\Models\ActivityLog::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'action' => 'damaged',
            'description' => 'Item Rusak - ' . $request->catatan
        ]);

        return back()->with('success', 'Item berhasil dimarkah sebagai rusak!');
    }

    /**
     * Quick Action: Mark as lost
     */
    public function markAsLost(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'catatan' => 'required|string|max:500',
            'denda' => 'required|numeric|min:1000'
        ]);

        $peminjaman->markAsLost();
        $peminjaman->update([
            'catatan' => $request->catatan,
            'denda' => $request->denda
        ]);

        \App\Models\ActivityLog::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'action' => 'lost',
            'description' => 'Item Hilang - ' . $request->catatan,
            'metadata' => ['denda' => $request->denda]
        ]);

        return back()->with('success', 'Item berhasil dimarkah sebagai hilang!');
    }

    /**
     * Add activity note
     */
    public function addActivityNote(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'catatan' => 'required|string|max:500'
        ]);

        $peminjaman->update(['catatan' => $request->catatan]);

        \App\Models\ActivityLog::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'action' => 'note_added',
            'description' => $request->catatan
        ]);

        return back()->with('success', 'Catatan berhasil ditambahkan!');
    }
}
