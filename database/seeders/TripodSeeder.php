<?php

namespace Database\Seeders;

use App\Models\Tripod;
use Illuminate\Database\Seeder;

class TripodSeeder extends Seeder
{
    public function run(): void
    {
        Tripod::create([
            'nama_tripod' => 'Tripod Premium Canon',
            'merk' => 'Canon',
            'harga' => 50000,
            'harga_sewa' => 50000,
            'stok' => 5,
            'deskripsi' => 'Tripod berkualitas tinggi untuk fotografi profesional',
            'gambar' => 'tripod1.jpg',
            'status' => 'tersedia'
        ]);
        Tripod::create([
            'nama_tripod' => 'Tripod Sony Compact',
            'merk' => 'Sony',
            'harga' => 60000,
            'harga_sewa' => 60000,
            'stok' => 3,
            'deskripsi' => 'Tripod ringkas dengan desain modern',
            'gambar' => 'tripod2.jpg',
            'status' => 'tersedia'
        ]);
        Tripod::create([
            'nama_tripod' => 'Tripod Nikon Professional',
            'merk' => 'Nikon',
            'harga' => 45000,
            'harga_sewa' => 45000,
            'stok' => 4,
            'deskripsi' => 'Tripod profesional dari Nikon dengan stabilitas tinggi',
            'gambar' => 'tripod3.jpg',
            'status' => 'tersedia'
        ]);
    }
}