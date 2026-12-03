<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->increments('id_sewa');
            $table->unsignedInteger('id_user');
            $table->date('tgl_sewa');
            $table->date('tgl_kembali');
            $table->integer('total_harga');
            $table->string('foto_ktp', 255);
            $table->string('status_sewa', 50)->default('Menunggu Pembayaran');

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
