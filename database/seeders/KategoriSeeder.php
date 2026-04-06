<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Tripod Portable',
                'kode_kategori' => 'TP-001',
                'deskripsi' => 'Tripod ringan yang mudah dibawa dan portable untuk kebutuhan fotografi'
            ],
            [
                'nama_kategori' => 'Tripod Profesional',
                'kode_kategori' => 'TP-002',
                'deskripsi' => 'Tripod kuat untuk penggunaan profesional dengan stabilitas tinggi'
            ],
            [
                'nama_kategori' => 'Tripod Studio',
                'kode_kategori' => 'TP-003',
                'deskripsi' => 'Tripod berat untuk studio fotografi dan videografi'
            ],
            [
                'nama_kategori' => 'Tripod Video',
                'kode_kategori' => 'TV-001',
                'deskripsi' => 'Tripod khusus untuk pembuatan video berkualitas tinggi'
            ],
            [
                'nama_kategori' => 'Monopod',
                'kode_kategori' => 'MP-001',
                'deskripsi' => 'Monopod serbaguna untuk fotografi mobile dan event'
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::firstOrCreate(
                ['kode_kategori' => $kategori['kode_kategori']],
                $kategori
            );
        }

        echo "✅ Seeder Kategori berhasil! " . count($kategoris) . " kategori sudah dibuat.\n";
    }
}
