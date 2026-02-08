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
        // Add 'tidak_tersedia' to enum values for status column
        DB::statement("ALTER TABLE `alat` MODIFY `status` ENUM('tersedia','dipinjam','tidak_tersedia') NOT NULL DEFAULT 'tersedia'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum (remove 'tidak_tersedia')
        DB::statement("ALTER TABLE `alat` MODIFY `status` ENUM('tersedia','dipinjam') NOT NULL DEFAULT 'tersedia'");
    }
};
