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
            // Only add columns if they don't exist
            if (!Schema::hasColumn('peminjamans', 'approval_status')) {
                $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status_detail');
            }
            if (!Schema::hasColumn('peminjamans', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->after('approval_status');
            }
            if (!Schema::hasColumn('peminjamans', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('peminjamans', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('approved_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            if (Schema::hasColumn('peminjamans', 'approval_status')) {
                $table->dropColumn('approval_status');
            }
            if (Schema::hasColumn('peminjamans', 'approved_by')) {
                $table->dropForeignKeyIfExists(['approved_by']);
                $table->dropColumn('approved_by');
            }
            if (Schema::hasColumn('peminjamans', 'approved_at')) {
                $table->dropColumn('approved_at');
            }
            if (Schema::hasColumn('peminjamans', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
        });
    }
};
