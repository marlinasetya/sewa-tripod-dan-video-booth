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
        Schema::table('tripods', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('tripods', 'nama_tripod')) {
                $table->string('nama_tripod')->after('merk')->nullable();
            }
            if (!Schema::hasColumn('tripods', 'harga_sewa')) {
                $table->integer('harga_sewa')->after('harga')->nullable();
            }
            if (!Schema::hasColumn('tripods', 'stok')) {
                $table->integer('stok')->after('harga_sewa')->default(0);
            }
            if (!Schema::hasColumn('tripods', 'deskripsi')) {
                $table->text('deskripsi')->after('stok')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tripods', function (Blueprint $table) {
            if (Schema::hasColumn('tripods', 'nama_tripod')) {
                $table->dropColumn('nama_tripod');
            }
            if (Schema::hasColumn('tripods', 'harga_sewa')) {
                $table->dropColumn('harga_sewa');
            }
            if (Schema::hasColumn('tripods', 'stok')) {
                $table->dropColumn('stok');
            }
            if (Schema::hasColumn('tripods', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
        });
    }
};
