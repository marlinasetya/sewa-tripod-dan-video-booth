<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewaan;
use App\Models\VideoBooth;
use App\Models\Tripod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // ✅ FIX

class PenyewaanController extends Controller
{
    // =========================
    // LIST DATA
    // =========================
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $penyewaans = Penyewaan::with(['user', 'tripod', 'videobooth'])
            ->when($search, function ($q) use ($search) {
                $q->where('nama_penyewa', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%");
                  });
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($startDate, fn($q) => $q->where('tanggal_sewa', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('tanggal_sewa', '<=', $endDate))
            ->latest('tanggal_sewa')
            ->paginate(15);

        return view('admin.penyewaan.index', compact('penyewaans', 'search', 'status', 'startDate', 'endDate'));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return view('admin.penyewaan.create', [
            'users' => User::where('role', 'user')->get(),
            'tripods' => Tripod::all(),
            'videobooths' => VideoBooth::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nama_penyewa' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'tripod_id' => 'nullable|exists:tripods,id',
            'videobooth_id' => 'nullable|exists:videobooths,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'total_harga' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,approved,active,returned,returned_rusak,returned_hilang,cancelled,rejected',
        ]);

        $durasi = Carbon::parse($validated['tanggal_sewa'])
            ->diffInDays(Carbon::parse($validated['tanggal_kembali']));

        $penyewaan = Penyewaan::create([
            ...$validated,
            'durasi_hari' => $durasi
        ]);

        return redirect()->route('admin.penyewaan.show', $penyewaan)
            ->with('success', 'Penyewaan berhasil dibuat!');
    }

    // =========================
    // DETAIL
    // =========================
    public function show(Penyewaan $penyewaan)
    {
        $penyewaan->load(['user', 'tripod', 'videobooth']);
        return view('admin.penyewaan.show', compact('penyewaan'));
    }

    // =========================
    // EDIT
    // =========================
    public function edit(Penyewaan $penyewaan)
    {
        return view('admin.penyewaan.edit', [
            'penyewaan' => $penyewaan->load(['user', 'tripod', 'videobooth']),
            'users' => User::where('role', 'user')->get(),
            'tripods' => Tripod::all(),
            'videobooths' => VideoBooth::all()
        ]);
    }

    public function update(Request $request, Penyewaan $penyewaan)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nama_penyewa' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'jumlah' => 'required|integer|min:1',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'total_harga' => 'required|numeric|min:0',
            'denda' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'kondisi_kembali' => 'nullable|string',
            'catatan_kembali' => 'nullable|string',
            'status' => 'required|in:pending,approved,active,returned,returned_rusak,returned_hilang,cancelled,rejected',
        ]);

        $durasi = Carbon::parse($validated['tanggal_sewa'])
            ->diffInDays(Carbon::parse($validated['tanggal_kembali']));

        $penyewaan->update([
            ...$validated,
            'durasi_hari' => $durasi,
            'denda' => $validated['denda'] ?? 0
        ]);

        return redirect()->route('admin.penyewaan.show', $penyewaan)
            ->with('success', 'Berhasil diperbarui!');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();
        return redirect()->route('admin.penyewaan.index')->with('success', 'Berhasil dihapus!');
    }

    // =========================
    // STATUS FLOW
    // =========================
    public function approve(Penyewaan $p)
    {
        if ($p->status !== 'pending') return back()->with('error', 'Tidak valid');

        $p->update(['status' => 'approved']);
        return back()->with('success', 'Disetujui!');
    }

    public function reject(Request $r, Penyewaan $p)
    {
        $r->validate(['alasan_ditolak' => 'required|min:5']);

        if ($p->status !== 'pending') return back()->with('error', 'Tidak valid');

        $p->update([
            'status' => 'rejected',
            'alasan_ditolak' => $r->alasan_ditolak
        ]);

        return back()->with('success', 'Ditolak!');
    }

    public function markAsActive(Penyewaan $p)
    {
        if ($p->status !== 'approved') return back()->with('error', 'Tidak valid');

        $p->update([
            'status' => 'active',
            'tanggal_sewa_aktual' => now()
        ]);

        return back()->with('success', 'Aktif!');
    }

    public function markAsReturned(Request $r, Penyewaan $p)
    {
        $r->validate([
            'kondisi_kembali' => 'required|in:baik,rusak,hilang'
        ]);

        if ($p->status !== 'active') return back()->with('error', 'Tidak valid');

        $status = match ($r->kondisi_kembali) {
            'rusak' => 'returned_rusak',
            'hilang' => 'returned_hilang',
            default => 'returned'
        };

        $p->update([
            'status' => $status,
            'kondisi_kembali' => $r->kondisi_kembali,
            'catatan_kembali' => $r->catatan_kembali,
            'tanggal_kembali_aktual' => now()
        ]);

        return back()->with('success', 'Dikembalikan!');
    }

    // =========================
    // LAPORAN
    // =========================
    public function laporan(Request $r)
    {
        $start = $r->start_date ?? Carbon::now()->subMonth();
        $end = $r->end_date ?? Carbon::now();

        $statusBreakdown = Penyewaan::whereBetween('tanggal_sewa', [$start, $end])
            ->groupBy('status')
            ->select('status', DB::raw('count(*) as total'))
            ->get();

        return view('admin.penyewaan.laporan', compact('start', 'end', 'statusBreakdown'));
    }
}