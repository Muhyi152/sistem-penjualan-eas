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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pelanggan_id')->constrained('pelanggans')->cascadeOnDelete();
        $table->string('kode_transaksi', 30)->unique();
        $table->date('tanggal_transaksi');
        $table->unsignedBigInteger('total_harga')->default(0);
        $table->enum('status', ['pending', 'lunas', 'batal'])->default('lunas');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
