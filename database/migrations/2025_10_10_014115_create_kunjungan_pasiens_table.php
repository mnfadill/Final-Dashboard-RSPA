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
        Schema::create('kunjungan_pasiens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poli_id')->constrained('polis')->onDelete('cascade');
            $table->string('no_rm')->nullable();
            $table->string('nama_pasien');
            $table->enum('jenis_kunjungan', ['baru', 'kontrol'])->default('baru');
            $table->date('tanggal_kunjungan');
            $table->time('waktu_kunjungan')->nullable();
            $table->text('keluhan')->nullable();
            $table->enum('status', ['menunggu', 'diperiksa', 'selesai'])->default('menunggu');
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index('tanggal_kunjungan');
            $table->index(['poli_id', 'tanggal_kunjungan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan_pasiens');
    }
};
