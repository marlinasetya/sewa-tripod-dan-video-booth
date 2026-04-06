<?php

namespace App\Http\Controllers\User;

use App\Models\Peminjaman;
use App\Models\Tripod;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function sewa($id)
    {
        $tripod = Tripod::findOrFail($id);

        // simpan peminjaman
        Peminjaman::create([
            'user_id' => Auth::id(),
            'tripod_id' => $tripod->id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        // ubah status tripod
        $tripod->update([
            'status' => 'disewa'
        ]);

        return back()->with('success', 'Berhasil menyewa tripod!');
    }
}