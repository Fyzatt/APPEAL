<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix invalid dates first
        DB::statement("UPDATE peminjaman SET tgl_disetujui = NULL WHERE tgl_disetujui = '0000-00-00'");
        DB::statement("UPDATE peminjaman SET tgl_pengembalian = NULL WHERE tgl_pengembalian = '0000-00-00'");
        
        // Modify status enum to include all required statuses
        Schema::table('peminjaman', function (Blueprint $table) {
            DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'dipinjam', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'pending'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        });
    }
};
