<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penyewaan;
use App\Models\User;
use App\Models\Tripod;
use App\Models\VideoBooth;
use Carbon\Carbon;

class PenyewaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $tripods = Tripod::all();
        $videobooths = VideoBooth::all();

        if ($users->isEmpty() || ($tripods->isEmpty() && $videobooths->isEmpty())) {
            $this->command->warn('Pastikan sudah ada User, Tripod, dan VideoBooth di database!');
            return;
        }

        $statuses = ['pending', 'approved', 'active', 'returned', 'returned_rusak', 'returned_hilang', 'cancelled', 'rejected'];
        $kondisiKembali = ['baik', 'rusak', 'hilang'];

        // Create 50 penyewaan records
        for ($i = 0; $i < 50; $i++) {
            $startDate = Carbon::now()->subDays(rand(1, 90));
            $endDate = $startDate->clone()->addDays(rand(1, 14));
            $durasi = $endDate->diffInDays($startDate);
            $basePrice = rand(100000, 500000);
            $totalHarga = $basePrice * $durasi;

            $status = $statuses[array_rand($statuses)];
            $penyewaan = new Penyewaan();
            $penyewaan->user_id = $users->random()->id;
            $penyewaan->tripod_id = !$tripods->isEmpty() && rand(0, 1) ? $tripods->random()->id : null;
            $penyewaan->videobooth_id = !$videobooths->isEmpty() && $penyewaan->tripod_id === null ? $videobooths->random()->id : null;
            $penyewaan->nama_penyewa = 'Penyewa ' . ($i + 1);
            $penyewaan->no_hp = '08' . str_pad(rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
            $penyewaan->jumlah = rand(1, 3);
            $penyewaan->tanggal_sewa = $startDate->toDateString();
            $penyewaan->tanggal_kembali = $endDate->toDateString();
            $penyewaan->durasi_hari = $durasi;
            $penyewaan->total_harga = $totalHarga;
            $penyewaan->status = $status;
            $penyewaan->notes = 'Catatan penyewaan untuk rental item';

            // Set actual dates if active or returned
            if (in_array($status, ['active', 'returned', 'returned_rusak', 'returned_hilang'])) {
                $penyewaan->tanggal_sewa_aktual = $startDate->clone()->addHours(rand(0, 12))->toDateTimeString();
            }

            if (in_array($status, ['returned', 'returned_rusak', 'returned_hilang'])) {
                $penyewaan->tanggal_kembali_aktual = $endDate->clone()->addHours(rand(0, 12))->toDateTimeString();
                $penyewaan->kondisi_kembali = $status === 'returned' ? 'baik' : ($status === 'returned_rusak' ? 'rusak' : 'hilang');
                $penyewaan->denda = $penyewaan->kondisi_kembali !== 'baik' ? rand(50000, 200000) : 0;
            } elseif ($status === 'rejected') {
                $penyewaan->alasan_ditolak = 'Tidak ada ketersediaan item pada tanggal yang diminta';
            }

            $penyewaan->save();
        }

        $this->command->info('✓ ' . Penyewaan::count() . ' penyewaan records berhasil dibuat!');
    }
}
