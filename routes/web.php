<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\DashboardRedirectHelper;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// DEBUG ROUTES - REMOVE BEFORE PRODUCTION
Route::get('/login-guide', function() {
    $stats = [
        'users_count' => \App\Models\User::count(),
        'tripods_count' => \App\Models\Tripod::count(),
    ];
    return view('debug.login-guide', ['stats' => $stats]);
})->name('debug.login-guide');

Route::get('/debug/users', function() {
    $users = \App\Models\User::all(['id', 'name', 'email', 'role', 'email_verified_at']);
    return response()->json($users);
});

Route::get('/debug/tripods', function() {
    $tripods = \App\Models\Tripod::all(['id', 'nama_tripod', 'merk', 'stok', 'harga_sewa']);
    return response()->json($tripods);
});

Route::get('/debug/test-user-login', function() {
    $user = User::where('email', 'user@gmail.com')->first();
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    
    Auth::login($user);
    return response()->json([
        'message' => 'Logged in as ' . $user->email,
        'user' => $user,
        'redirect' => route('dashboard')
    ]);
})->name('debug.login');

Route::get('/dashboard', function () {
    return redirect(DashboardRedirectHelper::getRoute());
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // User management
    Route::resource('user', App\Http\Controllers\Admin\UserController::class);

    // Kategori management
    Route::resource('kategori', App\Http\Controllers\Admin\KategoriController::class);

    // Tripod management
    Route::resource('tripod', App\Http\Controllers\TripodController::class);

    // Video Booth management
    Route::resource('videobooth', App\Http\Controllers\VideoBoothController::class);

    // Peminjaman management
    Route::resource('peminjaman', App\Http\Controllers\PeminjamanController::class);
    Route::patch('/peminjaman/{peminjaman}/approve', [App\Http\Controllers\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::patch('/peminjaman/{peminjaman}/reject', [App\Http\Controllers\PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::get('/peminjaman-laporan', [App\Http\Controllers\PeminjamanController::class, 'laporan'])->name('peminjaman.laporan');

    // Pengembalian management
    Route::resource('pengembalian', App\Http\Controllers\Admin\PengembalianController::class);
    Route::get('/pengembalian-laporan', [App\Http\Controllers\Admin\PengembalianController::class, 'laporan'])->name('pengembalian.laporan');

    // Penyewaan management
    Route::resource('penyewaan', App\Http\Controllers\PenyewaanController::class);
    Route::get('/penyewaan-laporan', [App\Http\Controllers\PenyewaanController::class, 'laporan'])->name('penyewaan.laporan');

    // Activity Log
    Route::get('/activity-log', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-log.index');
    Route::get('/activity-log/export', [App\Http\Controllers\Admin\ActivityLogController::class, 'export'])->name('activity-log.export');
});

// Petugas Routes
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Petugas\DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');

    // Peminjaman routes
    Route::get('/peminjaman', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/{peminjaman}/edit', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'edit'])->name('peminjaman.edit');
    Route::post('/peminjaman/{peminjaman}', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'update'])->name('peminjaman.update');
    Route::post('/peminjaman', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman-create', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'create'])->name('peminjaman.create');
    Route::get('/peminjaman-laporan', [App\Http\Controllers\Petugas\PeminjamanPetugasController::class, 'laporan'])->name('peminjaman.laporan');

    // Video Booth
    Route::get('/videobooth', [App\Http\Controllers\Petugas\VideoBoothController::class, 'index'])->name('videobooth.index');
    Route::get('/videobooth/{videobooth}', [App\Http\Controllers\Petugas\VideoBoothController::class, 'detail'])->name('videobooth.detail');
});

// User Routes
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');

    // Peminjaman
    Route::get('/peminjaman', [App\Http\Controllers\User\PeminjamanUserController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{peminjaman}/kembalikan', [App\Http\Controllers\User\PeminjamanUserController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    // Tripod
    Route::get('/tripod', function() {
        $tripods = \App\Models\Tripod::all();
        return view('user.tripods', compact('tripods'));
    })->name('tripod.index');
    Route::post('/tripod/{id}/sewa', [App\Http\Controllers\User\PeminjamanController::class, 'sewa'])->name('tripod.sewa');

    // Video Booth
    Route::get('/videobooth', [App\Http\Controllers\User\VideoBoothController::class, 'index'])->name('videobooth.index');
    Route::get('/videobooth/create/{videobooth}', [App\Http\Controllers\User\VideoBoothController::class, 'create'])->name('videobooth.create');
    Route::post('/videobooth/{videobooth}/store', [App\Http\Controllers\User\VideoBoothController::class, 'store'])->name('videobooth.store');
    Route::get('/videobooth/my-rentals', [App\Http\Controllers\User\VideoBoothController::class, 'myRentals'])->name('videobooth.my-rentals');
    Route::get('/videobooth/{penyewaan}/detail', [App\Http\Controllers\User\VideoBoothController::class, 'detail'])->name('videobooth.detail');
    Route::post('/videobooth/{penyewaan}/cancel', [App\Http\Controllers\User\VideoBoothController::class, 'cancel'])->name('videobooth.cancel');
});
