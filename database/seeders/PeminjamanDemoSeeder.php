<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\ActivityLog;
use App\Models\Tripod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PeminjamanDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user and tripod
        $user = User::where('role', 'user')->first();
        $tripod = Tripod::first();

        if (!$user || !$tripod) {
            echo "⚠️ User atau Tripod tidak ditemukan. Lewati seeder.\n";
            return;
        }

        // 1. BARU (1 day ago)
        $p1 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'dipinjam',
            'status_detail' => 'baru',
            'tanggal_pinjam' => Carbon::now()->subDay(),
            'tanggal_kembali_estimasi' => Carbon::now()->addDays(7),
            'catatan' => 'Peminjaman baru menunggu konfirmasi'
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p1->id,
            'user_id' => 1,
            'action' => 'created',
            'description' => 'Peminjaman dibuat'
        ]);

        // 2. DIKONFIRMASI (2 days ago)
        $p2 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 2,
            'status' => 'dipinjam',
            'status_detail' => 'dikonfirmasi',
            'tanggal_pinjam' => Carbon::now()->subDays(2),
            'tanggal_kembali_estimasi' => Carbon::now()->addDays(5),
            'catatan' => 'Sudah dikonfirmasi, menunggu diambil'
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p2->id,
            'user_id' => 1,
            'action' => 'confirmed',
            'description' => 'Peminjaman dikonfirmasi'
        ]);

        // 3. DIAMBIL (3 days ago)
        $p3 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'dipinjam',
            'status_detail' => 'diambil',
            'tanggal_pinjam' => Carbon::now()->subDays(3),
            'tanggal_kembali_estimasi' => Carbon::now()->addDays(4),
            'catatan' => 'Item sudah diambil dan dalam penggunaan'
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p3->id,
            'user_id' => 1,
            'action' => 'taken',
            'description' => 'Item sudah diambil'
        ]);

        // 4. TERLAMBAT 5 HARI
        $p4 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'dipinjam',
            'status_detail' => 'diambil',
            'tanggal_pinjam' => Carbon::now()->subDays(12),
            'tanggal_kembali_estimasi' => Carbon::now()->subDays(5), // 5 days overdue
            'catatan' => '🔴 TERLAMBAT - Hubungi peminjam'
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p4->id,
            'user_id' => 1,
            'action' => 'taken',
            'description' => 'Item sudah diambil'
        ]);

        // 5. DIKEMBALIKAN
        $p5 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'dikembalikan',
            'status_detail' => 'dikembalikan',
            'tanggal_pinjam' => Carbon::now()->subDays(7),
            'tanggal_kembali_estimasi' => Carbon::now()->subDays(1),
            'tanggal_kembali' => Carbon::now()->subDays(1),
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p5->id,
            'user_id' => 1,
            'action' => 'returned',
            'description' => 'Item dikembalikan dalam kondisi baik'
        ]);

        // 6. RUSAK (Damage Report)
        $p6 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'rusak',
            'status_detail' => 'rusak',
            'tanggal_pinjam' => Carbon::now()->subDays(5),
            'tanggal_kembali_estimasi' => Carbon::now()->addDays(2),
            'tanggal_kembali' => Carbon::now()->subDays(1),
            'catatan' => 'Lensa retak, perlu perbaikan profesional',
            'denda' => 500000
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p6->id,
            'user_id' => 1,
            'action' => 'damaged',
            'description' => 'Item rusak - lensa retak'
        ]);

        // 7. HILANG
        $p7 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'hilang',
            'status_detail' => 'hilang',
            'tanggal_pinjam' => Carbon::now()->subDays(10),
            'tanggal_kembali_estimasi' => Carbon::now()->subDays(4),
            'catatan' => 'Item hilang saat transportasi',
            'denda' => 900000
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p7->id,
            'user_id' => 1,
            'action' => 'lost',
            'description' => 'Item hilang - merekomendasikan investigasi'
        ]);

        // 8. DALAM PEMERIKSAAN
        $p8 = Peminjaman::create([
            'user_id' => $user->id,
            'item_id' => $tripod->id,
            'item_type' => Tripod::class,
            'jumlah' => 1,
            'status' => 'dipinjam',
            'status_detail' => 'dalam_pemeriksaan',
            'tanggal_pinjam' => Carbon::now()->subDays(6),
            'tanggal_kembali_estimasi' => Carbon::now()->subDays(1),
            'tanggal_kembali' => Carbon::now(),
            'catatan' => 'Dalam pemeriksaan kondisi sebelum di-return ke stock'
        ]);
        ActivityLog::create([
            'peminjaman_id' => $p8->id,
            'user_id' => 1,
            'action' => 'returned',
            'description' => 'Item diterima, dalam pemeriksaan'
        ]);

        echo "✅ Seeder berhasil! 8 peminjaman demo sudah dibuat.\n";
    }
}
