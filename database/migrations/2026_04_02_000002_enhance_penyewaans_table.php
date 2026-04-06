<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('penyewaans', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('penyewaans', 'status')) {
                $table->string('status')->default('pending')->after('total_harga');
            }
            if (!Schema::hasColumn('penyewaans', 'jumlah')) {
                $table->integer('jumlah')->default(1)->after('total_harga');
            }
            if (!Schema::hasColumn('penyewaans', 'tanggal_sewa_aktual')) {
                $table->dateTime('tanggal_sewa_aktual')->nullable()->after('tanggal_sewa');
            }
            if (!Schema::hasColumn('penyewaans', 'tanggal_kembali_aktual')) {
                $table->dateTime('tanggal_kembali_aktual')->nullable()->after('tanggal_kembali');
            }
            if (!Schema::hasColumn('penyewaans', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
            if (!Schema::hasColumn('penyewaans', 'kondisi_kembali')) {
                $table->string('kondisi_kembali')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('penyewaans', 'catatan_kembali')) {
                $table->text('catatan_kembali')->nullable()->after('kondisi_kembali');
            }
            if (!Schema::hasColumn('penyewaans', 'denda')) {
                $table->decimal('denda', 15, 2)->default(0)->after('catatan_kembali');
            }
            if (!Schema::hasColumn('penyewaans', 'alasan_ditolak')) {
                $table->text('alasan_ditolak')->nullable()->after('denda');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            // We don't drop columns in down() for safety
        });
    }
};
