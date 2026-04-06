<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Tripod;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $tripods = Tripod::all();
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->where('item_type', Tripod::class)
            ->latest()
            ->get();
        
        return view('user.dashboard', compact('tripods', 'peminjamans'));
    }
}