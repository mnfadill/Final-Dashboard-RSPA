<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tambahkan indexes untuk optimasi query performance
     */
    public function up(): void
    {
        Schema::table('kunjungan_pasiens', function (Blueprint $table) {
            // Index pada tanggal_kunjungan (paling sering di-query)
            $table->index('tanggal_kunjungan', 'idx_tanggal_kunjungan');
            
            // Index pada poli_id (untuk filter per poli)
            $table->index('poli_id', 'idx_poli_id');
            
            // Index pada jenis_kunjungan (untuk filter baru/kontrol)
            $table->index('jenis_kunjungan', 'idx_jenis_kunjungan');
            
            // Composite index untuk query yang sering (tanggal + poli)
            $table->index(['tanggal_kunjungan', 'poli_id'], 'idx_tanggal_poli');
            
            // Composite index untuk query bulanan (year-month)
            $table->index(['tanggal_kunjungan', 'jenis_kunjungan'], 'idx_tanggal_jenis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kunjungan_pasiens', function (Blueprint $table) {
            // Drop indexes in reverse order
            $table->dropIndex('idx_tanggal_jenis');
            $table->dropIndex('idx_tanggal_poli');
            $table->dropIndex('idx_jenis_kunjungan');
            $table->dropIndex('idx_poli_id');
            $table->dropIndex('idx_tanggal_kunjungan');
        });
    }
};
