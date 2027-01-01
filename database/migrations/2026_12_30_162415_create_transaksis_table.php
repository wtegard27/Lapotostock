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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique(); // Contoh: TRX-20261230-001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Kasir/Karyawan
            $table->string('nama_pembeli');
            $table->decimal('total_harga', 15, 2);
            $table->decimal('total_keuntungan', 15, 2)->default(0);
            $table->date('tanggal_transaksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
