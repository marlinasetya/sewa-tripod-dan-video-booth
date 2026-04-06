<?php

namespace App\Http\Controllers;

use App\Models\VideoBooth;
use Illuminate\Http\Request;

class VideoBoothController extends Controller
{
    public function index()
    {
        $videobooths = VideoBooth::all();
        return view('admin.videobooth.index', compact('videobooths'));
    }

    public function create()
    {
        return view('admin.videobooth.create');
    }

    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nama' => 'required',
            'merk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('videobooth','public');
        }

        VideoBooth::create([
            'nama' => $request->nama,
            'merk' => $request->merk,
            'harga' => $request->harga,   // ✅ benar
            'stok' => $request->stok,
            'gambar' => $gambar
        ]);

        return redirect()->route('admin.videobooth.index')
        ->with('success','Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $videobooth = VideoBooth::findOrFail($id);
        return view('admin.videobooth.edit', compact('videobooth'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'merk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $videobooth = VideoBooth::findOrFail($id);

        $data = [
            'nama' => $request->nama,
            'merk' => $request->merk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('videobooth', 'public');
        }

        $videobooth->update($data);

        return redirect()->route('admin.videobooth.index')
            ->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $data = VideoBooth::findOrFail($id);
        $data->delete();

        return redirect()->route('admin.videobooth.index')
        ->with('success','Data berhasil dihapus!');
    }
}