<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videobooths', function (Blueprint $table) {
            if (!Schema::hasColumn('videobooths', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('merk');
            }
        });
    }

    public function down(): void
    {
        Schema::table('videobooths', function (Blueprint $table) {
            // Don't drop in down for safety
        });
    }
};
