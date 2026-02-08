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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');

            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->cascadeOnDelete();

            $table->foreignId('id_alat')
                ->constrained('alat', 'id_alat')
                ->cascadeOnDelete();

            $table->foreignId('id_petugas')
                ->constrained('users', 'id_user')
                ->cascadeOnDelete();

            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_pengembalian');
            $table->enum('status', ['dipinjam', 'dikembalikan']);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
