<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            // Kolom tanggal kembali yang diharapkan
            if (!Schema::hasColumn('peminjamans', 'tanggal_kembali_estimasi')) {
                $table->date('tanggal_kembali_estimasi')->nullable()->after('tanggal_pinjam');
            }
            
            // Catatan/deskripsi
            if (!Schema::hasColumn('peminjamans', 'catatan')) {
                $table->text('catatan')->nullable()->after('status');
            }
            
            // Kolom untuk tracking aktivitas
            if (!Schema::hasColumn('peminjamans', 'denda')) {
                $table->decimal('denda', 8, 2)->default(0)->after('catatan');
            }
            
            // Status detail
            if (!Schema::hasColumn('peminjamans', 'status_detail')) {
                $table->string('status_detail')->default('baru')->after('status');
                // nilai: baru, dikonfirmasi, diambil, dalam_pemeriksaan, dikembalikan, hilang, rusak
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            if (Schema::hasColumn('peminjamans', 'tanggal_kembali_estimasi')) {
                $table->dropColumn('tanggal_kembali_estimasi');
            }
            if (Schema::hasColumn('peminjamans', 'catatan')) {
                $table->dropColumn('catatan');
            }
            if (Schema::hasColumn('peminjamans', 'denda')) {
                $table->dropColumn('denda');
            }
            if (Schema::hasColumn('peminjamans', 'status_detail')) {
                $table->dropColumn('status_detail');
            }
        });
    }
};