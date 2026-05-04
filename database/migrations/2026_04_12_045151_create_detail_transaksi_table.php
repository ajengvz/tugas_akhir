<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
    $table->id('id_detail');

    $table->unsignedBigInteger('id_transaksi');
    $table->unsignedBigInteger('id_perangko');

    $table->integer('jumlah');
    $table->integer('harga_satuan');
    $table->integer('subtotal');

    $table->timestamps();

    $table->foreign('id_transaksi')
        ->references('id_transaksi')
        ->on('transaksis')
        ->onDelete('cascade');

    $table->foreign('id_perangko')
        ->references('id_perangko')
        ->on('perangkos')
        ->onDelete('cascade');
});
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};