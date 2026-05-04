<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->unsignedBigInteger('id_admin');
            $table->string('nama_customer')->nullable(); // ✅ TAMBAHAN
            $table->date('tanggal');
            $table->integer('total_harga');
            $table->timestamps();

            // (opsional tapi bagus) relasi ke users
$table->foreign('id_admin')
      ->references('id_admin')
      ->on('admins')
      ->onDelete('cascade');        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};