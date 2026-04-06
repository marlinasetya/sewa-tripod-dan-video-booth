<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\VideoBooth;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoBoothController extends Controller
{
    // LIST VIDEO BOOTHS
    public function index()
    {
        $videobooths = VideoBooth::where('stok', '>', 0)->get();
        
        return view('user.videobooth.index', compact('videobooths'));
    }

    // RENTAL FORM
    public function create(VideoBooth $videobooth)
    {
        return view('user.videobooth.create', compact('videobooth'));
    }

    // STORE RENTAL
    public function store(Request $request, VideoBooth $videobooth)
    {
        $validated = $request->validate([
            'jumlah' => 'required|numeric|min:1|max:' . $videobooth->stok,
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'durasi_hari' => 'required|numeric|min:1|max:30',
        ]);

        $tanggal_kembali = \Carbon\Carbon::parse($validated['tanggal_sewa'])->addDays($validated['durasi_hari']);
        $total_harga = $videobooth->harga * $validated['durasi_hari'] * $validated['jumlah'];

        Penyewaan::create([
            'user_id' => Auth::id(),
            'videobooth_id' => $videobooth->id,
            'tanggal_sewa' => $validated['tanggal_sewa'],
            'tanggal_kembali' => $tanggal_kembali,
            'durasi_hari' => $validated['durasi_hari'],
            'jumlah' => $validated['jumlah'],
            'total_harga' => $total_harga,
            'status' => 'pending',
            'notes' => $request->notes ?? null,
        ]);

        return redirect()->route('user.videobooth.my-rentals')
            ->with('success', 'Permintaan sewa VideoBooth berhasil dikirim!');
    }

    // MY RENTALS
    public function myRentals()
    {
        $rentals = Penyewaan::where('user_id', Auth::id())
            ->where('videobooth_id', '!=', null)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.videobooth.my-rentals', compact('rentals'));
    }

    // DETAIL RENTAL
    public function detail(Penyewaan $penyewaan)
    {
        // Check authorization
        if ($penyewaan->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.videobooth.detail', compact('penyewaan'));
    }

    // CANCEL RENTAL
    public function cancel(Penyewaan $penyewaan)
    {
        if ($penyewaan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($penyewaan->status !== 'pending') {
            return back()->with('error', 'Hanya bisa membatalkan rental yang masih pending');
        }

        $penyewaan->update(['status' => 'cancelled']);

        return back()->with('success', 'Rental dibatalkan');
    }
}
