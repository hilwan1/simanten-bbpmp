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
        Schema::table('riwayat_permintaan', function (Blueprint $table) {
            // 1. Drop foreign key lama yang salah (ke users)
            $table->dropForeign('fk_riwayat_permintaan_users');
            
            // 2. Buat foreign key baru yang benar (ke pegawai)
            $table->foreign('id_pegawai', 'fk_riwayat_permintaan_pegawai')
                  ->references('id_pegawai')
                  ->on('pegawai')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_permintaan', function (Blueprint $table) {
            // Kembalikan ke foreign key lama (jika rollback)
            $table->dropForeign('fk_riwayat_permintaan_pegawai');
            
            $table->foreign('id_pegawai', 'fk_riwayat_permintaan_users')
                  ->references('id')
                  ->on('users')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }
};