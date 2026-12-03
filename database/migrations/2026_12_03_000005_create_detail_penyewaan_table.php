<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penyewaan', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_sewa');
            $table->unsignedInteger('id_alat');
            $table->integer('jumlah');
            $table->integer('subtotal');

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_alat')
                ->references('id_alat')
                ->on('alat_outdoor')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penyewaan');
    }
};
