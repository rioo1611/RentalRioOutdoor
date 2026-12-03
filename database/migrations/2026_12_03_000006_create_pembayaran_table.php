<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_bayar');
            $table->unsignedInteger('id_sewa')->unique();
            $table->string('metode_bayar', 50);
            $table->string('bukti_bayar', 255);
            $table->string('status_bayar', 50)->default('Menunggu Verifikasi');

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
