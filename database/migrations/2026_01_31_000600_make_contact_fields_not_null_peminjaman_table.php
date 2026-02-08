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
        // Ensure no NULL values remain
        DB::table('peminjaman')->whereNull('email')->update(['email' => '']);
        DB::table('peminjaman')->whereNull('phone')->update(['phone' => '']);

        // Alter columns to NOT NULL using raw SQL (avoids doctrine/dbal requirement)
        DB::statement("ALTER TABLE `peminjaman` MODIFY `email` VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE `peminjaman` MODIFY `phone` VARCHAR(255) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `peminjaman` MODIFY `email` VARCHAR(255) NULL");
        DB::statement("ALTER TABLE `peminjaman` MODIFY `phone` VARCHAR(255) NULL");
    }
};
