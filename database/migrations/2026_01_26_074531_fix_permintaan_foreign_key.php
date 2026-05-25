<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('permintaan', function (Blueprint $table) {
            // Hapus foreign key lama
            $table->dropForeign('permintaan_id_users_foreign');
            
            // Tambah foreign key baru yang benar
            $table->foreign('id_pegawai')
                  ->references('id_pegawai')
                  ->on('pegawai')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('permintaan', function (Blueprint $table) {
            // Kembalikan ke kondisi semula jika rollback
            $table->dropForeign(['id_pegawai']);
            
            $table->foreign('id_pegawai')
                  ->references('id')
                  ->on('users')
                  ->onUpdate('cascade');
        });
    }
};