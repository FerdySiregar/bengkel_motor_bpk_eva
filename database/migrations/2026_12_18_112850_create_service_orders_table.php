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
    Schema::create('service_orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
        $table->foreignId('mekanik_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('kode_nota')->unique();
        $table->string('nama_pelanggan');
        $table->enum('jenis_transaksi', ['beli_barang', 'servis_barang']);
        $table->enum('format_nota', ['nota_barang_saja', 'nota_gabung_jasa']);
        $table->integer('biaya_jasa')->default(0);
        $table->integer('total_harga');
        $table->dateTime('tanggal_transaksi');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
