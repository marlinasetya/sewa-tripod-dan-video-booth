<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengembalians = Pengembalian::with(['peminjaman', 'user'])
            ->latest()
            ->paginate(15);

        return view('admin.pengembalian.index', compact('pengembalians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $peminjamans = Peminjaman::where('status', '!=', 'dikembalikan')
            ->whereNull('pengembalians.id', 'left join')
            ->with('user', 'tripod', 'videobooth')
            ->get();

        return view('admin.pengembalian.create', compact('peminjamans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'tanggal_pengembalian' => 'required|date',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|integer|min:0',
        ]);

        $pengembalian = Pengembalian::create(array_merge(
            $validated,
            ['user_id' => Auth::id()]
        ));

        // Update peminjaman status
        $pengembalian->peminjaman->update(['status' => 'dikembalikan']);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create',
            'description' => 'Pengembalian dicatat untuk peminjaman #' . $pengembalian->peminjaman_id,
        ]);

        return redirect()->route('admin.pengembalian.show', $pengembalian)
            ->with('success', 'Pengembalian berhasil dicatat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman', 'user', 'peminjaman.tripod', 'peminjaman.videobooth']);
        return view('admin.pengembalian.show', compact('pengembalian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengembalian $pengembalian)
    {
        return view('admin.pengembalian.edit', compact('pengembalian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|integer|min:0',
            'status' => 'required|in:pending,selesai',
        ]);

        $pengembalian->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update',
            'description' => 'Pengembalian #' . $pengembalian->id . ' diperbarui',
        ]);

        return redirect()->route('admin.pengembalian.show', $pengembalian)
            ->with('success', 'Pengembalian berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengembalian $pengembalian)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete',
            'description' => 'Pengembalian #' . $pengembalian->id . ' dihapus',
        ]);

        $pengembalian->delete();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil dihapus');
    }

    /**
     * Export pengembalian report
     */
    public function laporan()
    {
        $pengembalians = Pengembalian::with(['peminjaman', 'user'])
            ->latest()
            ->get();

        return view('admin.pengembalian.laporan', compact('pengembalians'));
    }
}
