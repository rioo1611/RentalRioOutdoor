<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->increments('id_kembali');
            $table->unsignedInteger('id_sewa')->unique();
            $table->date('tgl_dikembalikan');
            $table->string('kondisi_alat', 100);
            $table->integer('denda')->default(0);

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
