<?php

namespace App\Http\Controllers;

use App\Models\Tripod;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TripodController extends Controller
{
    // ================= Admin =================

    // Tampilkan semua tripod untuk admin
    public function index()
    {
        $tripods = Tripod::latest()->get();
        return view('admin.tripod.index', compact('tripods'));
    }

    // Form tambah tripod
    public function create()
    {
        return view('admin.tripod.create');
    }

    // Simpan tripod baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_tripod' => 'required',
            'merk' => 'required',
            'harga_sewa' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('tripods', $namaFile, 'public');
            $data['gambar'] = 'tripods/' . $namaFile;
        }

        Tripod::create($data);

        return redirect()->route('admin.tripod.index')
            ->with('success', 'Data berhasil disimpan');
    }

    // Form edit tripod
    public function edit(Tripod $tripod)
    {
        return view('admin.tripod.edit', compact('tripod'));
    }

    // Update tripod
    public function update(Request $request, Tripod $tripod)
    {
        $data = $request->validate([
            'nama_tripod' => 'required',
            'merk' => 'required',
            'harga_sewa' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($tripod->gambar) {
                Storage::disk('public')->delete($tripod->gambar);
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('tripods', $namaFile, 'public');
            $data['gambar'] = 'tripods/' . $namaFile;
        }

        $tripod->update($data);

        return redirect()->route('admin.tripod.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // Hapus tripod
    public function destroy(Tripod $tripod)
    {
        if ($tripod->gambar) {
            Storage::disk('public')->delete($tripod->gambar);
        }

        $tripod->delete();

        return redirect()->route('admin.tripod.index')
            ->with('success', 'Data berhasil dihapus');
    }

    // ================= User =================

    // Tampilkan tripod untuk user
    public function indexUser()
    {
        $tripods = Tripod::where('stok', '>', 0)->get();
        return view('user.tripods', compact('tripods'));
    }

    // User sewa tripod
    public function sewa(Tripod $tripod)
    {
        if ($tripod->stok < 1) {
            return back()->with('error', 'Stok tripod tidak tersedia');
        }

        // Simpan data peminjaman
        Peminjaman::create([
            'user_id' => Auth::id(),
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'dipinjam',
            'tanggal_pinjam' => now(),
        ]);

        // Kurangi stok
        $tripod->stok -= 1;
        $tripod->save();

        return back()->with('success', 'Berhasil menyewa tripod!');
    }
}