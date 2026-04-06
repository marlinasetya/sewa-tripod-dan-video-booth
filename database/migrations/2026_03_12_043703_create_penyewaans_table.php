<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penyewa');
            $table->string('no_hp');

            $table->unsignedBigInteger('tripod_id')->nullable()->index();
            $table->unsignedBigInteger('videobooth_id')->nullable()->index();

            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');

            $table->integer('durasi_hari')->default(1);
            $table->decimal('total_harga',15,2)->default(0);

            $table->timestamps();

            $table->foreign('tripod_id')
                  ->references('id')
                  ->on('tripods')
                  ->onDelete('set null');

            $table->foreign('videobooth_id')
                  ->references('id')
                  ->on('videobooths')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};