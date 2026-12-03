<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_outdoor', function (Blueprint $table) {
            $table->increments('id_alat');
            $table->unsignedInteger('id_kategori');
            $table->string('nama_alat', 120);
            $table->integer('harga_per_hari');
            $table->integer('stok')->default(0);
            $table->string('status', 30)->default('Tersedia');

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_outdoor');
    }
};
