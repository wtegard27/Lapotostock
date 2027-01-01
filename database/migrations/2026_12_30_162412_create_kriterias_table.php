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
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kriteria', 10)->unique(); // Contoh: C1, C2, C3
            $table->string('nama_kriteria'); // Contoh: Harga, Prosesor, RAM
            $table->decimal('bobot', 5, 2); // Contoh: 0.25 atau 25.00
            $table->enum('jenis', ['cost', 'benefit']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};
